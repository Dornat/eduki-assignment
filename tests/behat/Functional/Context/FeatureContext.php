<?php
declare(strict_types=1);

namespace LMP\Vouchers\Tests\Functional\Context;

use \RuntimeException;
use Behat\Gherkin\Node\{PyStringNode, TableNode};
use GuzzleHttp\Client;
use LMP\ApiTests\RestApiContext;
use LMP\Json\Json;
use LMP\Types\Scalar\NotEmptyString;
use Throwable;

class FeatureContext extends RestApiContext
{
    protected array $lastResponsePayload = [];

    /**
     * @BeforeSuite
     */
    public static function registerHttpClient(): void
    {
        static::$httpClient = new Client(['http_errors' => false, 'base_uri' => \getenv('APP_BASE_URL')]);
        $retries = 100;

        while (--$retries > 0) {
            try {
                $response = static::$httpClient->request('GET', '/generate');

                if (100 <= $response->getStatusCode() && 600 > $response->getStatusCode()) {
                    break;
                }
            } catch (Throwable $e) {
                \fwrite(\STDERR, $e->getMessage() . \PHP_EOL);
                \sleep(1);
            }
        }
    }

    /**
     * @Given /^I have a voucher "([^"]+)" with following data:$/
     */
    public function iHaveASimpleVoucherWithFollowingData(string $name, TableNode $table): void
    {
        $this->iRequestWithPayload('POST', '/generate', $table);
        $this->checkResponseCode();
        Assert::assertArrayHasKey('code', $this->lastResponsePayload);

        $this->setPlaceHolder($name, $this->lastResponsePayload['code']);
    }

    /**
     * @Then /^I apply voucher "([^"]+)" to the following items:$/
     */
    public function iApplyVoucherToTheFollowingItems(string $name, PyStringNode $string): void
    {
        $items = Json::decode(new NotEmptyString((string)$string))->getValue() ?? [];
        $payload = Json::encode(['items' => $items, 'code' => $this->replacePlaceHolder($name)])->getValue();
        $this->iRequestWithJsonPayload('POST', '/apply', new PyStringNode([(string)$payload], 0));
        $this->checkResponseCode();
        Assert::assertArrayHasKey('items', $this->lastResponsePayload);
        Assert::assertArrayHasKey('code', $this->lastResponsePayload);
        Assert::assertEquals($this->replacePlaceHolder($name), $this->lastResponsePayload['code']);
        Assert::assertIsArray($this->lastResponsePayload['items']);

        foreach ($items as $k => $requestItem) {
            Assert::assertArrayHasKey($k, $this->lastResponsePayload['items']);
            $responseItem = $this->lastResponsePayload['items'][$k];

            Assert::assertIsArray($responseItem);
            Assert::assertArrayHasKey('id', $responseItem);
            Assert::assertArrayHasKey('price', $responseItem);
            Assert::assertArrayHasKey('price_with_discount', $responseItem);

            Assert::assertSame($requestItem['id'], $responseItem['id']);
            Assert::assertSame($requestItem['price'], $responseItem['price']);
        }
    }

    /**
     * @Given /^the item with id (\d+) should have a discount of (\d+) cents$/
     */
    public function theItemWithIdShouldHaveADiscountOfCents(int $id, int $discount): void
    {
        foreach ($this->lastResponsePayload['items'] as $item) {
            if ($item['id'] === $id) {
                Assert::assertSame($discount, $item['price'] - $item['price_with_discount']);
            }
        }
    }

    /**
     * @Given /^the item with id (\d+) should have a discount between (\d+) and (\d+) cents$/
     */
    public function theItemWithIdShouldHaveADiscountBetweenCents(int $id, int $from, int $to): void
    {
        foreach ($this->lastResponsePayload['items'] as $item) {
            if ($item['id'] === $id) {
                Assert::assertBetweenValues($item['price'] - $item['price_with_discount'], $from, $to);
            }
        }
    }

    /**
     * @Given /^I should get a leftover voucher "([^"]+)" with (\d+) cents discount$/
     */
    public function iShouldGetALeftoverVoucherWithCentsDiscount(string $name, int $discount): void
    {
        Assert::assertArrayHasKey('leftover_voucher', $this->lastResponsePayload);
        Assert::assertArrayHasKey('code', $this->lastResponsePayload['leftover_voucher']);
        Assert::assertArrayHasKey('discount', $this->lastResponsePayload['leftover_voucher']);
        Assert::assertSame($discount, $this->lastResponsePayload['leftover_voucher']['discount']);
        $this->setPlaceHolder($name, $this->lastResponsePayload['leftover_voucher']['code']);
    }

    /**
     * @Given /^i should not get a leftover voucher$/
     */
    public function iShouldNotGetALeftoverVoucher(): void
    {
        Assert::assertArrayNotHasKey('leftover_voucher', $this->lastResponsePayload);
    }

    /**
     * @Given /^effective discount should be equal to (\d+)$/
     */
    public function effectiveDiscountShouldBeEqualTo(int $discount): void
    {
        Assert::assertSame(
            $discount,
            \array_sum(\array_column($this->lastResponsePayload['items'], 'price')) -
            \array_sum(\array_column($this->lastResponsePayload['items'], 'price_with_discount'))
        );
    }

    protected function checkResponseCode(): void
    {
        if ($this->lastResponse->getStatusCode() < 200 || $this->lastResponse->getStatusCode() > 299) {
            throw new RuntimeException(\sprintf("Unexpected response received.\nStatus Code: %d\nBody: %s", $this->lastResponse->getStatusCode(), $this->lastResponse->getBody()));
        }
    }
}
