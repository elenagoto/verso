<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    public function note(): ?string
    {
        return match ($this) {
            self::Draft => __('This is a draft.'),
            self::Archived => __('This article is archived.'),
            self::Published => null,
        };
    }
}
