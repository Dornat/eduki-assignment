Feature: Discountable flag
  Scenario: Ten cents even discount
    Given I have a voucher "awesome" with following data:
      | discount | 10    |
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
    And i should not get a leftover voucher

  Scenario: Leftover voucher
    Given I have a voucher "awesome" with following data:
      | discount | 100    |
      | type     | fixed |
    Then I apply voucher "awesome" to the following items:
      """
      [
          {
              "id": 1,
              "price": 76
          },
          {
              "id": 2,
              "price": 10,
              "discountable": false
          }
      ]
      """
    And effective discount should be equal to 76
    And the item with id 1 should have a discount of 76 cents
    And the item with id 2 should have a discount of 0 cents
    And I should get a leftover voucher "leftover" with 24 cents discount
    Then I apply voucher "leftover" to the following items:
      """
      [
          {
              "id": 1,
              "price": 20
          },
          {
              "id": 2,
              "price": 4
          }
      ]
      """
    And effective discount should be equal to 24
    And the item with id 1 should have a discount of 20 cents
    And the item with id 2 should have a discount of 4 cents
    And i should not get a leftover voucher
