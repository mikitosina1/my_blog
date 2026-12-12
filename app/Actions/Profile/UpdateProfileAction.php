<?php

namespace App\Actions\Profile;

use App\Data\Profile\UpdateProfileData;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdateProfileAction
{
    public function execute(User $user, UpdateProfileData $data): void
    {
        $user->name = $data->name;
        $user->lastname = $data->lastname ?? '';
        $user->email = $data->email;
        $user->date_of_birth = $data->dateOfBirth;

        $oldPhoto = NULL;

        if ($data->profilePhoto !== NULL){
            $filename = Str::random(40) . '.' . $data->profilePhoto->extension();
            $data->profilePhoto->storeAs('profile_photos', $filename, 'public');

            $oldPhoto = $user->profile_photo;
            $user->profile_photo = $filename;
        }

        if ($user->isDirty('email')){
            $user->email_verified_at = NULL;
        }

        $user->save();

        if ($oldPhoto && $oldPhoto !== 'defUser.jpg'){
            Storage::disk('public')->delete('profile_photos/' . $oldPhoto);
        }
    }
}
