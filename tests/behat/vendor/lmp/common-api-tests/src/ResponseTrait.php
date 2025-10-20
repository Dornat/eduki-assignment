<?php
declare(strict_types=1);

namespace LMP\CommonApiTests;

use Behat\Gherkin\Node\PyStringNode;
use LMP\Json\Json;
use LMP\Types\Scalar\NotEmptyString;
use PHPUnit\Framework\Assert;

trait ResponseTrait
{
    use PlaceholderTrait;

    protected string $lastResponseContent;

    protected array $lastResponsePayload;

    /**
     * @Then /^I save ([^ ]+) to "([^"]+)" placeholder$/
     */
    public function saveFieldToPlaceholder(string $fieldName, string $placeholder): void
    {
        $this->setPlaceHolder($placeholder, $this->lastResponsePayload[$fieldName]);
    }

    /**
     * @Given /^the "([^"]*)" property should be empty$/
     */
    public function thePropertyShouldBeEmpty($property)
    {
        Assert::assertEmpty($this->getPropertyValue($property));
    }

    /**
     * @Then /^the "([^"]*)" property should exist$/
     */
    public function thePropertyShouldExist(string $property): void
    {
        Assert::assertEquals(
            true,
            $this->payloadContains($property),
            "Asserting the $property property should exist in response \n\n" . $this->lastResponseContent
        );
    }

    /**
     * @Then /^the "([^"]*)" property should not exist$/
     */
    public function thePropertyShouldNotExist(string $property): void
    {
        Assert::assertEquals(
            false,
            $this->payloadContains($property),
            "Asserting the $property property should not exists in response \n\n" . $this->lastResponseContent
        );
    }

    /**
     * @Given /^the "([^"]*)" property should be equal to "([^"]*)"$/
     */
    public function thePropertyShouldBeEqualTo(string $property, $expectedValue)
    {
        $expectedValue = $this->replacePlaceHolder($expectedValue);
        $value = $this->getPropertyValue($property);

        if (\is_bool($value)) {
            $expectedValue = \filter_var($expectedValue, \FILTER_VALIDATE_BOOLEAN);
        }
        Assert::assertEquals($expectedValue, $value);
    }

    /**
     * @Given /^the "([^"]*)" property should be a JSON array of length (\d+)$/
     */
    public function thePropertyShouldBeAJSONArrayOfLength(string $property, int $expectedLength)
    {
        $value = $this->getPropertyValue($property);

        Assert::assertCount($expectedLength, $value, \var_export($value, true));
    }

    /**
     * @Given /^the body should be a JSON array of length (\d+)$/
     */
    public function theBodyShouldBeAJSONArrayOfLength(int $expectedLength)
    {
        $this->thePropertyShouldBeAJSONArrayOfLength('', $expectedLength);
    }

    /**
     * @Then /^response content should be equal to:$/
     */
    public function responseContentShouldBeEqualTo(PyStringNode $string)
    {
        Assert::assertEquals($this->replacePlaceHolder((string)$string), $this->lastResponseContent);
    }

    /**
     * @Then /^(?:the )?response body should contain "((?:[^"]|\\")*)"$/
     */
    public function responseBodyShouldContain(string $text): void
    {
        $expectedRegexp = '/' . \preg_quote($text) . '/i';
        Assert::assertRegExp($expectedRegexp, $this->lastResponseContent, "\n\n" . $this->lastResponseContent);
    }

    /**
     * @Given /^the "([^"]*)" property should contain JSON array:$/
     */
    public function thePropertyShouldContainJSONArray($property, PyStringNode $contains)
    {
        $constraint = new ArrayElementsSubset(Json::decode(new NotEmptyString($this->replacePlaceHolder((string)$contains)))->getValue(), true);

        Assert::assertThat($this->getPropertyValue($property), $constraint);
    }

    /**
     * @Given /^the response body should contain JSON array:$/
     */
    public function theResponseBodyShouldContainJSONArray(PyStringNode $string)
    {
        $this->thePropertyShouldContainJSONArray('', $string);
    }

    protected function getPropertyValue(string $property)
    {
        if (empty($property)) {
            return $this->lastResponsePayload;
        }
        $currentValue = $this->lastResponsePayload;

        foreach (\explode('.', $property) as $item) {
            if (\array_key_exists($item, $currentValue)) {
                $currentValue = $currentValue[$item];
            } else {
                Assert::fail("Property \"$property\" does not exist");
            }
        }

        return $currentValue;
    }

    protected function payloadContains(string $property): bool
    {
        $currentValue = $this->lastResponsePayload;

        foreach (\explode('.', $property) as $item) {
            if (!\array_key_exists($item, $currentValue)) {
                return false;
            }
            $currentValue = $currentValue[$item];
        }

        return true;
    }
}
