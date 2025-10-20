<?php
declare(strict_types=1);

namespace LMP\CommonApiTests\Tests\Functional\Context;

use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\TableNode;
use LMP\{CommonApiTests\ResponseTrait, Json\Json};

class FeatureContext implements Context
{
    use ResponseTrait;

    /**
     * @Given /^I have a data:$/
     */
    public function iHaveAData(TableNode $table)
    {
        $this->lastResponsePayload = $this->parseTableNode($table);
        $this->lastResponseContent = Json::encode($this->lastResponsePayload)->getValue();
    }

    /**
     * @Given /^I set placeholder "([^"]*)" to "([^"]*)"$/
     */
    public function iSetPlaceholderTo(string $placeholder, string $value)
    {
        $this->setPlaceHolder($placeholder, $value);
    }
}
