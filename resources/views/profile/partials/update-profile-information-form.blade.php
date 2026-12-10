<section>
	<header>
		<h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
			@lang('auth.profile_information')
		</h2>

		<p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
			@lang('auth.profile_information_explanation')
		</p>
	</header>

	<form id="send-verification" method="post" action="{{ route('verification.send') }}">
		@csrf
	</form>

	<form method="post" action="{{ route('old.profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
		@csrf
		@method('patch')

		<div>
			<x-input-label for="name" :value="__('auth.name')"/>
			<x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)"
						  required autofocus autocomplete="name"/>
			<x-input-error class="mt-2" :messages="$errors->get('name')"/>
		</div>

        <div>
            <x-input-label for="name" :value="__('auth.surname')"/>
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('lastname', $user->lastname)"
                          required autofocus autocomplete="lastname"/>
            <x-input-error class="mt-2" :messages="$errors->get('lastname')"/>
        </div>

		<div>
			<x-input-label for="email" :value="__('auth.email')"/>
			<x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
						  :value="old('email', $user->email)" required autocomplete="username"/>
			<x-input-error class="mt-2" :messages="$errors->get('email')"/>

			@if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
				<div>
					<p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
						@lang('auth.email_unverified')

						<button form="send-verification"
								class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
							@lang('auth.email_verification_resend')
						</button>
					</p>

					@if (session('status') === 'verification-link-sent')
						<p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
							@lang('auth.email_verification_sent')
						</p>
					@endif
				</div>
			@endif
		</div>

		<div>
			<x-input-label for="date_of_birth" :value="__('register.date_of_birth')"/>
			<x-text-input id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full"
						  :value="old('date_of_birth', $user->date_of_birth?->toDateString())" autocomplete="bday"/>
			<x-input-error class="mt-2" :messages="$errors->get('date_of_birth')"/>
		</div>

		<div>
			<x-input-label for="profile_photo" :value="__('register.photo')"/>
			<div class="mt-2 flex items-center gap-4">
				<img id="profile-photo-preview" src="{{ $user->profilePhotoUrl() }}" alt="{{ $user->name }}"
					 class="h-16 w-16 rounded-full border border-gray-300 object-cover dark:border-gray-600">
				<div class="flex-1">
					<input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/gif"
						   class="block w-full text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-blue-700 dark:text-gray-300">
					<p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JPG, PNG, GIF · до 2 МБ</p>
					<x-input-error class="mt-2" :messages="$errors->get('profile_photo')"/>
				</div>
			</div>
		</div>

		<script>
			document.getElementById('profile_photo')?.addEventListener('change', (event) => {
				const file = event.target.files?.[0];
				if (file) document.getElementById('profile-photo-preview').src = URL.createObjectURL(file);
			});
		</script>

		<div class="flex items-center gap-4">
			<x-primary-button>@lang('auth.save')</x-primary-button>

			@if (session('status') === 'profile-updated')
				<p
					x-data="{ show: true }"
					x-show="show"
					x-transition
					x-init="setTimeout(() => show = false, 2000)"
					class="text-sm text-gray-600 dark:text-gray-400"
				>{{ __('Saved.') }}</p>
			@endif
		</div>
	</form>
</section>
