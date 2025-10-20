Feature: HTTP Client Feature

    Scenario: Credential middleware is working
        Given I have a request context with the following request:
        """
        {
            "headers": {
                "Authorization": "auth",
                "X-Oauth-User": 1
            }
        }
        """
        And I have an HTTP client with the following middlewares:
        """
        {
            "CredentialsMiddleware": {}
        }
        """
        When I request "GET http://users:8080/test-endpoint"
        Then the response status code should be 200
        And the response body should contain an "Authorization" field with the value "auth"
        And the response body should contain an "X-Oauth-User" field with the value "1"

    Scenario: RequestHeadersProxy middleware is working
        Given I have a request context with the following request:
        """
        {
            "headers": {
                "x-log-level-debug": 1,
                "X-Log-Level-INFO": 2,
                "x-test": "test"
            }
        }
        """
        And I have an HTTP client with the following middlewares:
        """
        {
            "RequestHeadersProxyMiddleware": {
                "prefix": "x-log-level"
            }
        }
        """
        When I request "GET http://users:8080/test-endpoint"
        Then the response status code should be 200
        And the response body should contain an "x-log-level-debug" field with the value "1"
        And the response body should contain an "X-Log-Level-INFO" field with the value "2"
        And the response body should not contain an "x-test" attribute

    Scenario: RequestUID middleware is working
        Given I have a request context with the following request:
        """
        {
            "attributes": {
                "uid": 1
            }
        }
        """
        And I have an HTTP client with the following middlewares:
        """
        {
            "RequestUIDMiddleware": {}
        }
        """
        When I request "GET http://users:8080/test-endpoint"
        Then the response status code should be 200
        And the response body should contain an "X-Request-ID" field with the value "1"
        And the response body should not contain an "x-test" attribute

    Scenario: UserAgent middleware is working
        Given I have an HTTP client with the following middlewares:
        """
        {
            "UserAgentMiddleware": {
                "app_name": "MyApp",
                "app_version": "1.0"
            }
        }
        """
        When I request "GET http://users:8080/test-endpoint"
        Then the response status code should be 200
        And the response body should contain an "User-Agent" field with the value "MyApp/1.0"

    Scenario: UserAgent middleware and Credential middleware are working together
        Given I have a request context with the following request:
        """
        {
            "headers": {
                "Authorization": "auth",
                "X-Oauth-User": 1
            }
        }
        """
        And I have an HTTP client with the following middlewares:
        """
        {
            "CredentialsMiddleware": {},
            "UserAgentMiddleware": {
                "app_name": "MyApp",
                "app_version": "1.0"
            }
        }
        """
        When I request "GET http://users:8080/test-endpoint"
        Then the response status code should be 200
        And the response body should contain an "User-Agent" field with the value "MyApp/1.0"
        And the response body should contain an "Authorization" field with the value "auth"
        And the response body should contain an "X-Oauth-User" field with the value "1"
