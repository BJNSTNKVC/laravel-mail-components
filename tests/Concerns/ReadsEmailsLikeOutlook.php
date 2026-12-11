<?php

declare(strict_types=1);

namespace Bjnstnkvc\MailComponents\Tests\Concerns;

trait ReadsEmailsLikeOutlook
{
    /**
     * Markup classic Outlook reads.
     */
    private function outlook(string $html): string
    {
        $html = (string) preg_replace('/<!--\[if !mso\]><!-->.*?<!--<!\[endif\]-->/s', '', $html);

        return $this->others((string) preg_replace('/<!--\[if mso\]>(.*?)<!\[endif\]-->/s', '$1', $html));
    }

    /**
     * Markup every other client reads.
     */
    private function others(string $html): string
    {
        return (string) preg_replace('/<!--.*?-->/s', '', $html);
    }
}
