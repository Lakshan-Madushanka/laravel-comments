<?php

namespace LakM\Commenter\Data;

use Livewire\Wireable;

final class UserData implements Wireable
{
    public function __construct(
        public ?string $name,
        public ?string $email = null,
        public ?string $photo = null,
        public ?string $profileUrl = null,
    ) {
    }

    public function toLivewire(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'photo' => $this->photo,
            'profileUrl' => $this->profileUrl,
        ];
    }

    public static function fromLivewire($value): static
    {
        $name = $value['name'];
        $email = $value['email'];
        $photo = $value['photo'];
        $profileUrl = $value['profileUrl'] ?? null;

        return new UserData($name, $email, $photo, $profileUrl);
    }
}
