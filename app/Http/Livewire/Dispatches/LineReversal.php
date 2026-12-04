<?php

namespace App\Http\Livewire\Dispatches;

use App\Models\Dispatch;
use App\Services\Dispatches\DispatchLineReversalService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

/**
 * Modal placed once per dispatch list page:
 *  - mode "lines":  reverse selected lines of an approved dispatch, or issue
 *                   lines reversed earlier again;
 *  - mode "cancel": cancel the reversal of a whole dispatch.
 */
class LineReversal extends Component
{
    public $dispatch_id;
    public $mode = 'lines';
    public $selected_lines = [];
    public $reissue_lines = [];
    public $comments;

    protected $listeners = [
        'openLineReversal' => 'openLines',
        'openCancelReversal' => 'openCancel',
    ];

    public function openLines($id)
    {
        $this->open($id, 'lines');
    }

    public function openCancel($id)
    {
        $this->open($id, 'cancel');
    }

    private function open($id, string $mode)
    {
        $this->resetErrorBag();
        $this->dispatch_id = $id;
        $this->mode = $mode;
        $this->selected_lines = [];
        $this->reissue_lines = [];
        $this->comments = null;
        $this->dispatchBrowserEvent('show-dispatchLineReversalModal');
    }

    public function reverseLines()
    {
        $this->validate([
            'selected_lines' => 'required|array|min:1',
            'comments' => 'required|string|min:3',
        ], [
            'selected_lines.required' => 'Tick the lines to reverse.',
            'comments.required' => 'Please explain why these lines are being reversed.',
        ]);

        return $this->run(
            fn ($service, $dispatch) => $service->reverseLines($dispatch, $this->selected_lines, $this->comments, Auth::id()),
            'Selected lines reversed: their stock is back in stores and the dispatch bill was reposted.'
        );
    }

    public function reissueLines()
    {
        $this->validate(['reissue_lines' => 'required|array|min:1'], ['reissue_lines.required' => 'Tick the reversed lines to issue again.']);

        return $this->run(
            fn ($service, $dispatch) => $service->cancelLineReversal($dispatch, $this->reissue_lines, Auth::id()),
            'Line reversal cancelled: the lines are issued again.'
        );
    }

    public function cancelReversal()
    {
        $this->validate(['comments' => 'required|string|min:3'], ['comments.required' => 'Please explain why the reversal is being cancelled.']);

        return $this->run(
            fn ($service, $dispatch) => $service->cancelReversal($dispatch, $this->comments, Auth::id()),
            'Reversal cancelled: the dispatch is approved again and its stock issued as before.'
        );
    }

    private function run(callable $action, string $message)
    {
        $dispatch = Dispatch::findOrFail($this->dispatch_id);

        try {
            $action(app(DispatchLineReversalService::class), $dispatch);
        } catch (ValidationException $e) {
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => collect($e->errors())->flatten()->implode(' ')]);
            return;
        } catch (\Throwable $e) {
            report($e);
            $this->dispatchBrowserEvent('alert', ['type' => 'error', 'message' => $e->getMessage()]);
            return;
        }

        session()->flash('success', $message);

        return redirect(url()->previous());
    }

    public function render()
    {
        $dispatch = $this->dispatch_id
            ? Dispatch::with(['dispatch_items.product', 'dispatch_items.inventory', 'dispatch_items.tyre', 'dispatch_items.asset', 'dispatch_items.reversed_by'])->find($this->dispatch_id)
            : null;

        $problems = [];
        if ($dispatch && $this->mode === 'cancel' && $dispatch->isReversed()) {
            $lines = $dispatch->dispatch_items->whereNull('reversed_at')->where('status', 'returned');
            $problems = app(DispatchLineReversalService::class)->reissueProblems($dispatch, $lines);
        }

        return view('livewire.dispatches.line-reversal', [
            'dispatch' => $dispatch,
            'problems' => $problems,
        ]);
    }
}
