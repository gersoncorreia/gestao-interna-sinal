<?php

namespace Tests\Feature;

use App\Models\Mockup;
use App\Models\Order;
use App\Models\Quote;
use App\Models\ServiceOrder;
use App\Models\User;
use App\Models\WorkLog;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class WorkflowDeepeningTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $manager;
    private User $designer;
    private User $prod1;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->owner = User::where('email', 'dono@demo.sinal.local')->firstOrFail();
        $this->manager = User::where('email', 'gerente@demo.sinal.local')->firstOrFail();
        $this->designer = User::where('email', 'designer@demo.sinal.local')->firstOrFail();
        $this->prod1 = User::where('email', 'producao1@demo.sinal.local')->firstOrFail();
    }

    #[Test]
    public function order_360_and_quote_pdf_work_and_respect_section_110(): void
    {
        $order = Order::where('code', 'PV-2026-000001')->firstOrFail();
        $quote = Quote::where('code', 'ORC-2026-000001')->firstOrFail();

        $this->actingAs($this->owner)->get(route('orders.show', $order->id))->assertOk()->assertSee('Ficha 360°');
        $this->actingAs($this->manager)->get(route('orders.show', $order->id))->assertOk();
        $this->actingAs($this->designer)->get(route('orders.show', $order->id))->assertForbidden();
        $this->actingAs($this->prod1)->get(route('orders.show', $order->id))->assertForbidden();

        $this->actingAs($this->owner)->get(route('quotes.pdf', $quote->id))->assertOk();
        $this->actingAs($this->designer)->get(route('quotes.pdf', $quote->id))->assertForbidden();
        $this->actingAs($this->prod1)->get(route('quotes.pdf', $quote->id))->assertForbidden();
    }

    #[Test]
    public function designer_workspace_and_client_art_approval_with_mandatory_terms_work(): void
    {
        $this->actingAs($this->designer)->get(route('design.workspace'))->assertOk()->assertSee('Bancada de Artes');

        $order = Order::where('code', 'PV-2026-000001')->firstOrFail();
        $order->update(['artwork_approved' => false]);

        $mockup = Mockup::where('code', 'ART-2026-000001')->firstOrFail();
        $mockup->update(['status' => 'awaiting_approval', 'public_token' => Str::random(32)]);

        // Sem aceitar termo obrigatório da Seção 20 -> erro de validação
        $this->post(route('portal.art.decide', $mockup->public_token), [
            'decision' => 'approve',
            'client_name' => 'Eng. Marcos',
        ])->assertSessionHasErrors('accept_terms');

        // Aceitando termo -> aprova arte e libera flag no pedido
        $this->post(route('portal.art.decide', $mockup->public_token), [
            'decision' => 'approve',
            'client_name' => 'Eng. Marcos',
            'accept_terms' => 1,
        ])->assertRedirect();

        $this->assertEquals('approved', $mockup->fresh()->status);
        $this->assertTrue($order->fresh()->artwork_approved);
    }

    #[Test]
    public function production_operator_timer_records_duration_seconds(): void
    {
        $os1 = ServiceOrder::where('code', 'OS-2026-000001')->firstOrFail();

        Livewire::actingAs($this->prod1)
            ->test(\App\Livewire\Technical\OsShow::class, ['id' => $os1->id])
            ->call('recordAction', 'start')
            ->set('qtyProduced', 5)
            ->call('recordAction', 'finish');

        $finishLog = WorkLog::where('service_order_id', $os1->id)
            ->where('user_id', $this->prod1->id)
            ->where('action', 'finish')
            ->latest('created_at')
            ->first();

        $this->assertNotNull($finishLog);
        $this->assertGreaterThanOrEqual(1, $finishLog->duration_seconds);
        $this->assertEquals(5, $finishLog->quantity_produced);
    }
}
