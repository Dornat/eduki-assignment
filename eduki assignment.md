# Welcome to the 2nd interview at eduki\!

To understand the level of practical PHP skills we ask candidates to perform a one-hour project. It’s a real life problem from our project: discount calculation microservice.

## Your goal is to implement a "voucher" _microservice with two endpoints_:

* POST **/generate**. Creates a new voucher, generates and returns a unique voucher code (string) with a given discount (amount of cents).  

Accepts data in the following format:  
  
```json
{  
 "discount": 100 // integer, amount of cents
}
```

Sample response:  

```json
{
    "code": "ABX72CF"
}
```
    
* POST **/apply**. Applies the given voucher to given items. Accepts list of items (array) and voucher code (string). Returns given items with calculated discount. See the rules below.  
    
Accepts data in the following format:  

```json
{
    "items": [
        {
            "id": 1, // integer, unsigned, not zero  
            "price": 400 //integer, 1+ (cents)  
        },
        {
            "id": 2,
            "price": 600
        }
    ],
    "code": "ABX72CF"
}
```

Sample response:   

```json
{
    "items": [
        {
        "id": 1,
        "price": 400,
        "price_with_discount": 360
        },
        {
        "id": 2,
        "price": 600,
        "price_with_discount": 540
        }
    ],
    "code": "ABX72CF"
}
```


## The following rules apply to discount calculation:

1. Discount should be distributed based on the item's price among all the items. So that each of the items gets the same (as close as possible) relative discount (in %). For example, if there are two items with prices 400 cents and 600 cents, and we’re given a fixed discount of 100 cents (equivalent to 10% of the sum of two items in this case) – you should deduct exactly 40 cents from the first item’s price and 60 cents from the second item’s price. First now costs 360 cents (-10%), second costs 540 cents (-10%).  
2. It’s important that no money is created or lost: the sum of all discounted prices plus effective discount is exactly the sum of original item’s prices.
3. Effective discount should never exceed items total price (the sum of all items prices). In case voucher discount exceeds items total price, the leftover discount amount should be discarded. E.g. in case we have two items with prices 400 cents and 600 cents and we have a discount of 2000 cents. Your application should set **price\_with\_discount** to zero for both items and ignore the rest of the discount in this case.
4. Items in response should be in the same order as they were in request

## You can test your microservice (if you use Docker)

Here’s a docker-compose.yml file that you can use to run tests against your API:

```yaml
services:
    tests:
    image: "eduki/php-vouchers-assignment:latest"
    command: ["-s", "basic"]
    environment:
        APP_BASE_URL: "http://api"
```

Or, if you don’t use docker-compose in your project, just run the container directly:

```bash
docker run -it --rm --network=host --env APP_BASE_URL="http://localhost:8080" eduki/php-vouchers-assignment:latest -s basic
```

## How to approach this story?

* **Important**: you have 1 hour to complete this task. You’ll be given 10-15 minutes more though if time would run out on an interesting moment.  
* 1 hour is VERY limiting, so use all time winning hacks you know. Don’t try to show off, we value time-saving hacks in this particular story. Prefer most simple and most quick decisions.   
* For example, don’t bother yourself with data validation: you can safely assume that the items list will never be empty, data types will always be correct and will fit in memory, all fields will be in place with no duplicates and so on. No need to add any comments to your code, no need to build proper class hierarchies, just bare minimum, as quick as possible. You don’t even have to use a framework or a full-fledged database.

## How to save time with preparation:

1. Create a new empty project with some boilerplate code for HTTP API. Make sure you’re able to run it and it’s able to serve HTTP requests. You would need to write a little microservice with state and few endpoints to accept, process and return JSONs. 
2. Think twice before choosing frameworks and tools you’ve never used before. You’ll have limited time and you wouldn’t want to spend it on figuring out how to do X in Y.
3. If you are handy with Docker, create a docker-compose.yml file for your service, make sure it’s working. There’s a bunch of Behat test suites that will be run against your API. These tests are distributed as a docker image, you can use them to test your solution before, during or after writing. If you do so, make sure your API is available and returns at least 404 response on “GET /” (port number doesn’t matter). Add a storage service to your docker-compose.yml file, any would do. Download all the docker images beforehand to save time.



https://hub.docker.com/u/lehrermarktplatz

https://hub.docker.com/r/eduki/php-vouchers-assignment/tags
