<?php
declare(strict_types=1);

namespace LMP\CommonApiTests;

trait TimingTrait
{
    /**
     * @Given /^I wait for a bit$/
     * @Given /^I wait for a bit more$/
     */
    public function IWaitForABit()
    {
        \usleep(1_000_000);
    }

    /**
     * @Given /^I wait for "?(\d+)"? seconds?$/
     */
    public function IWaitForSeconds(int $seconds): void
    {
        \usleep($seconds * 1_000_000);
    }
}
