<?php
declare(strict_types=1);

namespace LMP\HttpClient\Tests\Functional\Context;

use \Exception;
use \ReflectionMethod;
use \Throwable;
use Behat\Gherkin\Node\PyStringNode;
use GuzzleHttp\Psr7\ServerRequest;
use GuzzleHttp\{Client, HandlerStack};
use League\Container\Container;
use LMP\HttpClient\Inflector\HandlerMiddlewaresInflector;
use LMP\Micro\HTTP\RequestContext;
use LMP\Types\Scalar\NotEmptyString;
use LMP\{ApiTests\RestApiContext, HttpClient\HTTPMethod, Json\Json};
use PHPUnit\Framework\Assert;
use Psr\Log\LoggerInterface;

class FeatureContext extends RestApiContext
{
    protected LoggerInterface $logger;

    protected static Container $container;

    protected static HandlerStack $handlerStack;

    protected static RequestContext $requestContext;

    protected static array $middlewares = [];

    public function __construct(LoggerInterface $logger)
    {
        $this->logger = $logger;
        $this->preflightCheck();
    }

    /**
     * @BeforeScenario
     */
    public static function registerHttpClient(): void
    {
        static::$httpClient = new Client(['http_errors' => false, 'base_uri' => 'http://' . static::$appName . ':6000']);
    }

    /**
     * @BeforeScenario
     */
    public static function registerContainer(): void
    {
        static::$container = new Container();
    }

    /**
     * @BeforeScenario
     */
    public static function registerRequestContext(): void
    {
        static::$requestContext = new RequestContext();
    }

    /**
     * @BeforeScenario
     */
    public static function registerHandlerStack(): void
    {
        static::$handlerStack = HandlerStack::create();
    }

    /**
     * @BeforeScenario
     */
    public static function emptyMiddlewares(): void
    {
        static::$middlewares = [];
    }

    /**
     * @When /^I have a request context with the Authorization header set to "([^"]*)" and the X-Oauth-User header set to "([^"]*)"$/
     */
    public function IHaveRequestContextWithAuthorizationHeaderAndXOauthUserHeader(string $auth, string $user): void
    {
        static::$requestContext->setRequest(new ServerRequest(HTTPMethod::GET, 'http://users:8080/test-endpoint', [
            'Authorization' => $auth,
            'X-Oauth-User' => $user,
        ]));
    }

    /**
     * @When /^I have a request context with the following headers:$/
     */
    public function IHaveRequestContextWithFollowingHeaders(PyStringNode $headers): void
    {
        $headers = Json::decode(new NotEmptyString($headers->getRaw()))->getValue();
        static::$requestContext->setRequest(new ServerRequest(HTTPMethod::GET, 'http://users:8080/test-endpoint', $headers));
    }

    /**
     * @When /^I have a request context with the following request:$/
     */
    public function IHaveRequestContextWithFollowingRequest(PyStringNode $settings): void
    {
        $headers = [];
        $settings = Json::decode(new NotEmptyString($settings->getRaw()))->getValue();

        if (isset($settings['headers'])) {
            $headers = $settings['headers'];
        }

        $request = new ServerRequest(HTTPMethod::GET, 'http://users:8080/test-endpoint', $headers);

        if (isset($settings['attributes'])) {
            foreach ($settings['attributes'] as $key => $value) {
                $request = $request->withAttribute($key, $value);
            }
        }

        static::$requestContext->setRequest($request);
    }

    /**
     * @When /^I have a request context with a request UID set to "([^"]*)"$/
     */
    public function IHaveRequestContextWithRequestUIDSetTo(string $uid): void
    {
        $request = new ServerRequest(HTTPMethod::GET, 'http://users:8080/test-endpoint', []);
        $request = $request->withAttribute('uid', $uid);
        static::$requestContext->setRequest($request);
    }

    /**
     * @Then /^I have an HTTP client with the following middlewares:$/
     */
    public function IHaveAnHTTPClientWithoutFollowingMiddlewares(PyStringNode $middlewares): void
    {
        $middlewares = Json::decode(new NotEmptyString($middlewares->getRaw()))->getValue();

        foreach ($middlewares as $middlewareClass => $params) {
            $middlewareClass = 'LMP\HttpClient\Transfer\Middleware\Request\\' . $middlewareClass;

            $reflection = new ReflectionMethod($middlewareClass, 'create');
            $requiresRequestContext = false;

            foreach ($reflection->getParameters() as $param) {
                if ($param->hasType() && 'LMP\Micro\HTTP\RequestContext' === $param->getType()->getName()) {
                    $requiresRequestContext = true;
                    break;
                }
            }

            if ($requiresRequestContext) {
                \array_unshift($params, static::$requestContext);
            }

            if (\class_exists($middlewareClass)) {
                static::$middlewares[] = $middlewareClass::create(...\array_values($params));
            }
        }

        static::$container->add('http_client.middleware', static::$middlewares);
        HandlerMiddlewaresInflector::registerMiddlewares(static::$handlerStack, static::$container);
        static::$httpClient = new Client(['http_errors' => false, 'base_uri' => 'http://' . static::$appName . ':6000', 'handler' => static::$handlerStack, 'with_credentials' => true]);
    }

    /**
     * @Then /^the response body should contain an "([^"]*)" field with the value "([^"]*)"$/
     */
    public function theResponseBodyShouldContain(string $attribute, string $data): void
    {
        Assert::assertNotNull($this->lastResponse);
        $responseArray = $this->parseWireMockHeadersResponse($this->lastResponseContent);
        Assert::assertArrayHasKey($attribute, $responseArray);
        Assert::assertEquals($responseArray[$attribute], $data);
    }

    /**
     * @Then /^the response body should not contain an "([^"]*)" attribute$/
     */
    public function theResponseBodyShouldNotContain(string $attribute): void
    {
        Assert::assertNotNull($this->lastResponse);
        $responseArray = $this->parseWireMockHeadersResponse($this->lastResponseContent);
        Assert::assertArrayNotHasKey($attribute, $responseArray);
    }

    protected function preflightCheck(): void
    {
        $client = new Client(['http_errors' => false, 'base_uri' => 'http://users:8080']);
        $attempts = 10;

        while (--$attempts >= 0) {
            try {
                if (200 === $client->request('GET', '/maintenance/heartbeat')->getStatusCode()) {
                    return;
                }
            } catch (Throwable $exception) {
            }
            \sleep(1);
        }

        throw new Exception('Could not connect to users');
    }

    protected function parseWireMockHeadersResponse(string $body): array
    {
        $string = \html_entity_decode(\trim($body, '{}'));
        $pairs = \explode(', ', $string);
        $headers = [];

        foreach ($pairs as $pair) {
            [$key, $value] = \explode('=', $pair);
            $headers[$key] = $value;
        }

        return $headers;
    }
}
