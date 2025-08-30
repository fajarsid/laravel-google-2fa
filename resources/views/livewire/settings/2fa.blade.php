<?php

use Livewire\Volt\Component;

new class extends Component {
    public $user, $urlQRCode, $secret, $otp;

    public function mount()
    {
        $this->user = auth()->user();
        $google2fa = app('pragmarx.google2fa');

        if ($this->user->google2fa_secret) {
            $this->secret = $this->user->google2fa_secret;
            $this->urlQRCode = $google2fa->getQRCodeInline(
                config('app.name'),
                $this->user->email,
                $this->secret
            );
        } else {
            $this->secret = $google2fa->generateSecretKey();
            $this->urlQRCode = $google2fa->getQRCodeInline(
                config('app.name'),
                $this->user->email,
                $this->secret
            );
        }
    }

    public function verifyOTP()
    {
        $this->validate([
            'otp' => 'required|digits:6',
        ]);

        $google2fa = app('pragmarx.google2fa');

        $valid = $google2fa->verifyKey($this->secret, $this->otp);

        if ($valid) {
            $this->user->google2fa_secret = $this->secret;
            $this->user->save();

            session()->flash('success', 'Two-Factor Authentication enabled successfully.');
        } else {
            session()->flash('error', 'Invalid One-Time Password. Please try again.');
        }
    }
};
?>


<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Google Two-Factor')" :subheading="__('Update the Google Two-Factor settings for your account')">
        <div>
            <p>Set up your Google Two-Factor Authentication by scanning the QR code below, Alternatively you can use the
                secret key: <strong>{{ $secret }}</strong>
                {!! $urlQRCode !!}
            </p>
        </div>
        <div>
            @if (session('success'))
                <div class="mt-4 p-3 rounded bg-green-100 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mt-4 p-3 rounded bg-red-100 text-red-800">
                    {{ session('error') }}
                </div>
            @endif
            <form wire:submit.prevent="verifyOTP">
                <flux:input label="Enter One-Time Password" placeholder="123456" wire:model="otp" type="text" />
                <div class="mt-4">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Verify') }}</flux:button>
                </div>
            </form>
        </div>
    </x-settings.layout>
</section>
