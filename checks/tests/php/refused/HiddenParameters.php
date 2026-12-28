<?php

declare(strict_types=1);

namespace Accepted;

// Refused: An array that carries named fields hides parameters
final class HiddenParameters
{
    /** @param array{to: string, from: string, title: string, text: string} $mail */
    public function send(array $mail): string
    {
        return $mail['to'] . $mail['from'] . $mail['title'] . $mail['text'];
    }
}
