Real-Time Price Display with API Rate Control

Objective
Build a small web application that displays live cryptocurrency price data while ensuring the system does not exceed the daily API call limit.
This task evaluates your skills in:
PHP backend development
MySQL database design
JavaScript frontend logic
API integration
Handling high traffic scenarios

API Details
API Endpoint
POST
https://,,,,,,/task_php_api.php
Headers
token: ab4086ecd47c568d5ba5739d4078988f

POST Body (form-data)
symbol: BTCUSDT


Sample API Response
{
  "status": 1,
  "message": "Success",
  "data": {
    "symbol": "BTCUSDT",
    "bidPrice": "49909.79",
    "bidQty": "1.082",
    "askPrice": "49909.80",
    "askQty": "0.044",
    "time": 1630569243145
  },
  "input": {
    "symbol": "BTCUSDT"
  }
}


API Limit
This is a paid API.
Maximum allowed:
3000 API calls per day

If the API is called more than 3000 times in one day, it will stop responding.
Your system must ensure that the limit is never exceeded, even if the website receives heavy traffic.

Functional Requirements
1. Display Live Price
Create a webpage that displays the following information:
Field
Description
Symbol
Trading symbol
Bid Price
Current bid price
Ask Price
Current ask price
Last Updated
Time of last update



Example display:
Symbol
Bid Price
Ask Price
Last Updated
BTCUSDT
49909.79
49909.80
12:30:01
ETHUSDT
2323.42
2133.22
12.30.10



2. Price Update Frequency
When the webpage is open:
Price must update every 60 seconds

If no visitors are on the webpage:
The API should not be called


3. High Traffic Scenario
Assume the website receives:
50,000 visitors per minute

Your system must ensure:
Only ONE API call per minute

Even when many users access the webpage simultaneously.

4. Daily API Call Tracking
Your system must track:
Total API calls made today
Remaining API calls
Display this information on the webpage.
Example:
API Calls Today: 120
Remaining Calls: 2880


5. API Failure Handling
If the API:
returns an error
becomes unreachable
returns invalid data
Your system must:
Show the last cached price

The webpage should never show empty values.

6. Frontend Behavior
Use JavaScript to request price data from your PHP endpoint.
Update interval:
Every 60 seconds

If the browser tab becomes inactive:
Stop updating the price

When the tab becomes active again:
Resume updates


Technical Requirements
Allowed technologies:
PHP
MySQL
JavaScript (AJAX / Fetch)
HTML / CSS
Must Use ANY Frameworks.


Deliverables
Submit a project containing:
PHP backend code
MySQL database schema
Frontend webpage
Instructions to run the project

Time Limit
120 minutes


Evaluation Criteria
Criteria
Description
PHP Logic
API integration and caching
MySQL Design
Efficient table structure
JavaScript
Correct AJAX implementation
Rate Limiting
Prevent API overuse
Error Handling
Proper fallback handling
Code Quality
Clean structure and readability



