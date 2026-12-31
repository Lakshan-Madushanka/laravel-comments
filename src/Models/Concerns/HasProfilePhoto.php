<?php

namespace LakM\Commenter\Models\Concerns;

trait HasProfilePhoto
{
    public function ownerPhotoUrl(): string
    {
        $owner = isset($this->userRelationshipName)
            ? $this->{$this->userRelationshipName}
            : $this;

        $col = config('commenter.profile_photo.url_column');

        if ($col) {
            if ($owner && ($url = $owner->{$col} ?? null)) {
                return $url;
            }

            if ($owner !== $this && ($url = $this->{$col} ?? null)) {
                return $url;
            }
        }

        if ($url = config('commenter.profile_photo.default.url')) {
            return $url;
        }

        $email = $this->profilePhotoEmail($owner);

        $hash = hash("sha256", strtolower(trim($email)));
        $d = config('commenter.profile_photo.default.gravatar.default');

        return "https://gravatar.com/avatar/{$hash}?d={$d}";
    }

    private function profilePhotoEmail(?object $owner): string
    {
        if ($owner === null) {
            return '';
        }

        $columns = array_unique([
            config('commenter.user_email_column'),
            'email',
        ]);

        foreach ($columns as $column) {
            if (!is_string($column) || $column === '') {
                continue;
            }

            $email = $owner->{$column} ?? null;

            if (is_string($email) && trim($email) !== '') {
                return $email;
            }
        }

        return '';
    }
}
