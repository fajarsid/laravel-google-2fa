<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $otp = '';

    public function verifyOtp()
    {
        $this->validate([
            'otp' => ['required'],
        ]);

        $google2fa = app('pragmarx.google2fa');

        $valid = $google2fa->verifyKey(auth()->user()->google2fa_secret, $this->otp);

        if ($valid) {
            session(['google2fa' => true]);
            return redirect()->route('dashboard')->with('success', 'Two-Factor Authentication enabled successfully.');
        } else {
            session()->flash('error', 'Invalid OTP. Please try again.');
        }
    }
};
?>


<div class="flex flex-col gap-6">
    <x-auth-header :title="__('Two-Factor Verification')" :description="__('Enter the OTP from your authenticator app')" />
    @if (session('success'))
        <div class="p-3 rounded bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-3 rounded bg-red-100 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="verifyOtp" class="flex flex-col gap-6">
        <flux:input
            wire:model="otp"
            :label="__('One Time Password (OTP)')"
            type="text"
            required
            :placeholder="__('Enter OTP')"
        />

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                {{ __('Verify OTP') }}
            </flux:button>
        </div>
    </form>

</div>
