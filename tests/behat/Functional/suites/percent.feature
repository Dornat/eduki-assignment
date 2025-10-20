Feature: Percent vouchers
    Scenario: Ten cents even discount
        Given I have a voucher "awesome" with following data:
            | discount | 10 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 10
                },
                {
                  "id": 2,
                  "price": 10
                }
            ]
        """
        And effective discount should be equal to 10
        And the item with id 1 should have a discount of 5 cents
        And the item with id 2 should have a discount of 5 cents

    Scenario: Ten cents proportional discount
        Given I have a voucher "awesome" with following data:
            | discount | 10 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 10
                },
                {
                  "id": 2,
                  "price": 20
                }
            ]
        """
        And effective discount should be equal to 10
        And the item with id 1 should have a discount of 3 cents
        And the item with id 2 should have a discount of 7 cents

    Scenario: Full discount
        Given I have a voucher "awesome" with following data:
            | discount | 15 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 5
                },
                {
                  "id": 2,
                  "price": 10
                }
            ]
        """
        And effective discount should be equal to 15
        And the item with id 1 should have a discount of 5 cents
        And the item with id 2 should have a discount of 10 cents

    Scenario: Fifteen cents proportional discount
        Given I have a voucher "awesome" with following data:
            | discount | 15 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 20
                },
                {
                  "id": 2,
                  "price": 35
                }
            ]
        """
        And effective discount should be equal to 15
        And the item with id 1 should have a discount of 5 cents
        And the item with id 2 should have a discount of 10 cents

    Scenario: Too big discount
        Given I have a voucher "awesome" with following data:
            | discount | 100 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 20
                },
                {
                  "id": 2,
                  "price": 35
                }
            ]
        """
        And effective discount should be equal to 55
        And the item with id 1 should have a discount of 20 cents
        And the item with id 2 should have a discount of 35 cents

    Scenario: Leap cents
        Given I have a voucher "awesome" with following data:
            | discount | 10 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 16
                },
                {
                  "id": 2,
                  "price": 16
                },
                {
                  "id": 3,
                  "price": 18
                }
            ]
        """
        And effective discount should be equal to 10
        And the item with id 1 should have a discount of 3 cents
        And the item with id 2 should have a discount of 3 cents
        And the item with id 3 should have a discount of 4 cents

    Scenario: Four items with tail
        Given I have a voucher "awesome" with following data:
            | discount | 5 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 5
                },
                {
                  "id": 2,
                  "price": 1
                },
                {
                  "id": 3,
                  "price": 1
                },
                {
                  "id": 4,
                  "price": 1
                },
                {
                  "id": 5,
                  "price": 1
                },
                {
                  "id": 5,
                  "price": 1
                }
            ]
        """
        And effective discount should be equal to 5
        And the item with id 1 should have a discount of 3 cents
        And the item with id 2 should have a discount of 1 cents
        And the item with id 3 should have a discount of 1 cents
        And the item with id 4 should have a discount of 0 cents
        And the item with id 5 should have a discount of 0 cents
        And the item with id 6 should have a discount of 0 cents

    Scenario: Three items five cents a piece
        Given I have a voucher "awesome" with following data:
            | discount | 14 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 5
                },
                {
                  "id": 2,
                  "price": 5
                },
                {
                  "id": 3,
                  "price": 5
                }
            ]
        """
        And effective discount should be equal to 14
        And the item with id 1 should have a discount of 5 cents
        And the item with id 2 should have a discount of 5 cents
        And the item with id 3 should have a discount of 4 cents

    Scenario: Two items five cents a piece
        Given I have a voucher "awesome" with following data:
            | discount | 5 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
        [
            {
              "id": 1,
              "price": 5
            },
            {
              "id": 2,
              "price": 5
            }
        ]
        """
        And effective discount should be equal to 5
        And the item with id 1 should have a discount of 3 cents
        And the item with id 2 should have a discount of 2 cents

    Scenario: Five leap cents
        Given I have a voucher "awesome" with following data:
            | discount | 20 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
        [
            {
              "id": 1,
              "price": 5
            },
            {
              "id": 2,
              "price": 5
            },
            {
              "id": 3,
              "price": 5
            },
            {
              "id": 4,
              "price": 5
            },
            {
              "id": 5,
              "price": 5
            },
            {
              "id": 6,
              "price": 5
            }
        ]
        """
        And effective discount should be equal to 20
        And the item with id 1 should have a discount between 3 and 4 cents
        And the item with id 2 should have a discount between 3 and 4 cents
        And the item with id 3 should have a discount between 3 and 4 cents
        And the item with id 4 should have a discount between 3 and 4 cents
        And the item with id 5 should have a discount between 3 and 4 cents
        And the item with id 6 should have a discount between 3 and 4 cents

    Scenario: Ten items
        Given I have a voucher "awesome" with following data:
            | discount | 200 |
            | type     | fixed |
        Then I apply voucher "awesome" to the following items:
        """
            [
                {
                  "id": 1,
                  "price": 16
                },
                {
                  "id": 2,
                  "price": 18
                },
                {
                  "id": 3,
                  "price": 34
                },
                {
                  "id": 4,
                  "price": 27
                },
                {
                  "id": 5,
                  "price": 76
                },
                {
                  "id": 6,
                  "price": 13
                },
                {
                  "id": 7,
                  "price": 5
                },
                {
                  "id": 8,
                  "price": 18
                },
                {
                  "id": 9,
                  "price": 7
                },
                {
                  "id": 10,
                  "price": 1
                }
            ]
        """
        And effective discount should be equal to 200
        And the item with id 1 should have a discount of 15 cents
        And the item with id 2 should have a discount of 17 cents
        And the item with id 3 should have a discount of 32 cents
        And the item with id 4 should have a discount of 25 cents
        And the item with id 5 should have a discount of 71 cents
        And the item with id 6 should have a discount of 12 cents
        And the item with id 7 should have a discount of 5 cents
        And the item with id 8 should have a discount of 17 cents
        And the item with id 9 should have a discount of 6 cents
        And the item with id 10 should have a discount of 0 cents

  Scenario: Half even discount
    Given I have a voucher "awesome" with following data:
      | discount | 50      |
      | type     | percent |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 10
          },
          {
              "id": 2,
              "price": 10
          }
      ]
      """
    And effective discount should be equal to 10
    And the item with id 1 should have a discount of 5 cents
    And the item with id 2 should have a discount of 5 cents

  Scenario: Ten percent proportional discount
    Given I have a voucher "awesome" with following data:
      | discount | 10      |
      | type     | percent |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 10
          },
          {
              "id": 2,
              "price": 20
          }
      ]
      """
    And effective discount should be equal to 3
    And the item with id 1 should have a discount of 1 cents
    And the item with id 2 should have a discount of 2 cents

  Scenario: Full discount
    Given I have a voucher "awesome" with following data:
      | discount | 100     |
      | type     | percent |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 5
          },
          {
              "id": 2,
              "price": 10
          }
      ]
      """
    And effective discount should be equal to 15
    And the item with id 1 should have a discount of 5 cents
    And the item with id 2 should have a discount of 10 cents

  Scenario: Fifteen percent proportional discount
    Given I have a voucher "awesome" with following data:
      | discount | 15      |
      | type     | percent |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 20
          },
          {
              "id": 2,
              "price": 35
          }
      ]
      """
    And effective discount should be equal to 8
    And the item with id 1 should have a discount of 3 cents
    And the item with id 2 should have a discount of 5 cents

  Scenario: Ten items
    Given I have a voucher "awesome" with following data:
      | discount | 78      |
      | type     | percent |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 16
          },
          {
              "id": 2,
              "price": 18
          },
          {
              "id": 3,
              "price": 34
          },
          {
              "id": 4,
              "price": 27
          },
          {
              "id": 5,
              "price": 76
          },
          {
              "id": 6,
              "price": 13
          },
          {
              "id": 7,
              "price": 5
          },
          {
              "id": 8,
              "price": 18
          },
          {
              "id": 9,
              "price": 7
          },
          {
              "id": 10,
              "price": 1
          }
      ]
      """
    And effective discount should be equal to 168
    And the item with id 1 should have a discount of 13 cents
    And the item with id 2 should have a discount of 14 cents
    And the item with id 3 should have a discount of 27 cents
    And the item with id 4 should have a discount of 21 cents
    And the item with id 5 should have a discount of 59 cents
    And the item with id 6 should have a discount of 10 cents
    And the item with id 7 should have a discount of 4 cents
    And the item with id 8 should have a discount of 14 cents
    And the item with id 9 should have a discount of 5 cents
    And the item with id 10 should have a discount of 1 cents
