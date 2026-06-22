<?php

namespace App\Traits;

use App\Models\DocumentTransition;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * HasWorkflowState — Odoo-style document state machine.
 *
 * Each model using this trait must implement:
 *   - workflowStates(): array   — list of all valid states with labels + colors
 *   - allowedTransitions(): array — ['from_state' => [['to' => 'state', 'label' => '...', 'color' => '...', 'icon' => '...', 'roles' => [...]], ...]]
 *
 * The trait provides:
 *   - transitionTo(string $state, ?string $reason): void
 *   - canTransitionTo(string $state): bool
 *   - getStateLabel(): string
 *   - getStateColor(): string  (returns Tailwind/CSS color class)
 *   - getStateIcon(): string
 *   - getAvailableTransitions(): array
 *   - getTransitionHistory(): Collection
 */
trait HasWorkflowState
{
    /**
     * Define all valid states.
     * Must return: ['state_key' => ['label' => '...', 'color' => '...', 'icon' => '...']]
     */
    abstract public function workflowStates(): array;

    /**
     * Define allowed state transitions.
     * Must return: ['from_state' => [['to' => '...', 'label' => '...', 'color' => '...', 'icon' => '...', 'roles' => [...]], ...]]
     * 'roles' is optional — empty means any authenticated user can transition.
     */
    abstract public function allowedTransitions(): array;

    /**
     * The column that holds the workflow state. Override if needed.
     */
    public function workflowStatusColumn(): string
    {
        return 'workflow_status';
    }

    /**
     * Get the current workflow state value.
     */
    public function getWorkflowStatus(): string
    {
        return $this->{$this->workflowStatusColumn()} ?? 'draft';
    }

    /**
     * Get human-readable label for the current state.
     */
    public function getStateLabel(): string
    {
        $states = $this->workflowStates();
        return $states[$this->getWorkflowStatus()]['label'] ?? ucfirst($this->getWorkflowStatus());
    }

    /**
     * Get CSS color class for the current state badge.
     */
    public function getStateColor(): string
    {
        $states = $this->workflowStates();
        return $states[$this->getWorkflowStatus()]['color'] ?? 'gray';
    }

    /**
     * Get icon (Heroicon name) for the current state.
     */
    public function getStateIcon(): string
    {
        $states = $this->workflowStates();
        return $states[$this->getWorkflowStatus()]['icon'] ?? 'document';
    }

    /**
     * Returns true if the current user can transition to $targetState.
     */
    public function canTransitionTo(string $targetState): bool
    {
        $current = $this->getWorkflowStatus();
        $transitions = $this->allowedTransitions()[$current] ?? [];

        foreach ($transitions as $t) {
            if ($t['to'] === $targetState) {
                // Check role restriction if defined
                if (! empty($t['roles'])) {
                    $user = Auth::user();
                    if (! $user || ! in_array($user->role ?? $user->getRoleNames()->first(), $t['roles'])) {
                        return false;
                    }
                }
                return true;
            }
        }

        return false;
    }

    /**
     * Get all transitions the current user can make from the current state.
     */
    public function getAvailableTransitions(): array
    {
        $current = $this->getWorkflowStatus();
        $allTransitions = $this->allowedTransitions()[$current] ?? [];
        $user = Auth::user();

        return array_values(array_filter($allTransitions, function ($t) use ($user) {
            if (empty($t['roles'])) {
                return true;
            }
            if (! $user) {
                return false;
            }
            $userRole = $user->role ?? null;
            return in_array($userRole, $t['roles']);
        }));
    }

    /**
     * Perform a state transition.
     *
     * @throws \RuntimeException if the transition is not allowed.
     */
    public function transitionTo(string $targetState, ?string $reason = null, array $metadata = []): void
    {
        if (! $this->canTransitionTo($targetState)) {
            throw new \RuntimeException(
                "Cannot transition {$this->getWorkflowStatus()} → {$targetState} on " . class_basename($this) . " #{$this->id}"
            );
        }

        $fromState = $this->getWorkflowStatus();
        $transitions = $this->allowedTransitions()[$fromState] ?? [];
        $transitionDef = collect($transitions)->firstWhere('to', $targetState);

        // Update the model
        $this->update([$this->workflowStatusColumn() => $targetState]);

        // Log the transition
        try {
            DocumentTransition::create([
                'document_type'   => get_class($this),
                'document_id'     => $this->id,
                'from_state'      => $fromState,
                'to_state'        => $targetState,
                'transition_name' => $transitionDef['label'] ?? null,
                'transitioned_by' => Auth::id(),
                'reason'          => $reason,
                'metadata'        => ! empty($metadata) ? $metadata : null,
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to log workflow transition: {$e->getMessage()}");
        }

        // Trigger model transition hook if defined
        $methodName = 'afterTransitionTo' . \Illuminate\Support\Str::studly($targetState);
        if (method_exists($this, $methodName)) {
            $this->$methodName($fromState, $reason, $metadata);
        }

        if (method_exists($this, 'afterAnyTransition')) {
            $this->afterAnyTransition($fromState, $targetState, $reason, $metadata);
        }
    }

    /**
     * Get the transition history for this document (newest first).
     */
    public function getTransitionHistory()
    {
        return DocumentTransition::where('document_type', get_class($this))
            ->where('document_id', $this->id)
            ->with('transitionedBy')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Check if document is in a "terminal" (final) state.
     */
    public function isTerminalState(): bool
    {
        $states = $this->workflowStates();
        return ($states[$this->getWorkflowStatus()]['terminal'] ?? false) === true;
    }

    /**
     * Check if document is in a specific state.
     */
    public function inState(string $state): bool
    {
        return $this->getWorkflowStatus() === $state;
    }
}
