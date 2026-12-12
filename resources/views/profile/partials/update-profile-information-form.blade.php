<section>

    <header>
        <h2 class="text-lg font-bold text-white">
            {{ __('pages/profile/edit.info_heading') }}
        </h2>

        <p class="mt-1 text-xs text-slate-400">
            {{ __('pages/profile/edit.info_subtitle') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- معاينة الصورة الحالية + رفع صورة جديدة -->
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full overflow-hidden bg-slate-800 border border-slate-700 flex items-center justify-center text-red-500 font-bold uppercase shrink-0">
                @if(auth()->user()->getFirstMediaUrl('avatar_imgs', 'medium'))
                    <img src="{{ auth()->user()->getFirstMediaUrl('avatar_imgs', 'medium') }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                @else
                    {{ substr(auth()->user()->name, 0, 2) }}
                @endif
            </div>

            <div class="flex-1">
                <x-input-label for="avatar" :value="__('pages/profile/edit.profile_picture')" />
                <input id="avatar" name="avatar" type="file" class="mt-1 block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-red-400 hover:file:bg-slate-700 cursor-pointer" accept="image/*" />
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('pages/profile/edit.name')" class="text-xs font-semibold text-slate-300 mb-1" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-slate-950 border-slate-800 text-slate-200 placeholder-slate-500 focus:border-red-600 focus:ring-red-600/50 rounded-lg text-sm" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-rose-400 text-xs" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('pages/profile/edit.email')" class="text-xs font-semibold text-slate-300 mb-1" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-slate-950 border-slate-800 text-slate-200 placeholder-slate-500 focus:border-red-600 focus:ring-red-600/50 rounded-lg text-sm" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2 text-rose-400 text-xs" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-xs mt-2 text-slate-400">
                        {{ __('pages/profile/edit.unverified_email') }}

                        <button form="send-verification" class="underline text-xs text-slate-400 hover:text-slate-200 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            {{ __('pages/profile/edit.resend_verification') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-xs text-emerald-400">
                            {{ __('pages/profile/edit.verification_link_sent') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold text-xs px-4 py-2 rounded-lg transition duration-200 shadow-sm shadow-red-600/20">
                {{ __('pages/profile/edit.save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs text-emerald-400 font-medium"
                >{{ __('pages/profile/edit.saved') }}</p>
            @endif
        </div>
    </form>
</section>