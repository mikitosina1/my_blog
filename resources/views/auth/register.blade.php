<x-app-layout>
	@vite(['resources/css/auth/register.css'])
	<div class="auth_cloud">

		<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
			@csrf

			<!-- Name -->
			<div>
				<x-input-label for="name" :value="__('register.name')"/>
				<x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
							  autofocus autocomplete="name"/>
				<x-input-error :messages="$errors->get('name')" class="mt-2"/>
			</div>

			<!-- Lastname -->
			<div>
				<x-input-label for="lastname" :value="__('register.sname')"/>
				<x-text-input id="lastname" class="block mt-1 w-full" type="text" name="lastname"
							  :value="old('lastname')" autocomplete="lastname"/>
				<x-input-error :messages="$errors->get('lastname')" class="mt-2"/>
			</div>

			<!-- Date of birth -->
			<div class="mt-4">
				<x-input-label for="date_of_birth" :value="__('register.date_of_birth')"/>
				<x-text-input id="date_of_birth" class="block mt-1 w-full" type="date" name="date_of_birth"
							  :value="old('date_of_birth')" autocomplete="bday"/>
				<x-input-error :messages="$errors->get('date_of_birth')" class="mt-2"/>
			</div>

			<!-- Email Address -->
			<div class="mt-4">
				<x-input-label for="email" :value="__('register.email')"/>
				<x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
							  required autocomplete="username"/>
				<x-input-error :messages="$errors->get('email')" class="mt-2"/>
			</div>

			<!-- Password -->
			<div class="mt-4">
				<x-input-label for="password" :value="__('register.pw')"/>

				<x-text-input id="password" class="block mt-1 w-full"
							  type="password"
							  name="password"
							  required autocomplete="new-password"/>

				<x-input-error :messages="$errors->get('password')" class="mt-2"/>
			</div>

			<!-- Confirm Password -->
			<div class="mt-4">
				<x-input-label for="password_confirmation" :value="__('register.2pw')"/>

				<x-text-input id="password_confirmation" class="block mt-1 w-full"
							  type="password"
							  name="password_confirmation" required autocomplete="new-password"/>

				<x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
			</div>

			<!-- Photo -->
			<div class="mt-4">
				<x-input-label for="profile_photo" :value="__('register.photo')"/>

				<x-photo-input id="profile_photo" class="block mt-1 w-full"
							   type="file"
							   name="profile_photo"
							   :enctype="true"/>

				<x-input-error :messages="$errors->get('profile_photo')" class="mt-2"/>
			</div>

			<!-- BIO -->
			<div class="mt-4">
				<x-input-label for="bio" :value="__('register.bio')"/>

				<x-textarea-input id="bio" class="block mt-1 w-full"
								  type="text"
								  name="bio"/>
			</div>

			<div class="flex items-center justify-end mt-4">
				<a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
				   href="{{ route('login') }}">
					{{ __('auth.has_account') }}
				</a>

				<x-primary-button class="ms-4">
					{{ __('register.subm') }}
				</x-primary-button>
			</div>
		</form>
	</div>
</x-app-layout>
