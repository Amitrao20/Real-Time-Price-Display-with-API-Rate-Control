Project Setup & Explanation (My Approach)
Project Status

The project is complete and working.
I’ve implemented both backend and frontend, and everything is connected properly.

 What I Built
Database Design

I used 3 tables to keep things clean and scalable:

crypto_prices
Stores the latest price of each symbol along with timestamp (used for caching)
api_call_logs
Keeps track of every API call for debugging and monitoring
daily_api_quotas
Tracks how many API calls are used in a day (limit = 3000)

Backend (Laravel)

I divided the logic into services to keep things organized:

CryptoApiService
Handles external API calls and stores response in DB
RateLimiterService
This is important — it checks:
whether 60 seconds have passed
whether daily limit is reached
PriceUpdateService
This acts as the main logic layer
It decides:
fetch new data OR
return cached data
CryptoPriceController
Handles API endpoints and sends JSON response to frontend
UpdateCryptoPriceJob
Added for background processing (if needed for scaling)
Frontend

I used Blade + JavaScript.

Features:

Live crypto price display
Auto refresh every 60 seconds
Manual update button
Add/remove symbols
Stops updates when tab is inactive
Shows API usage (calls + remaining)
##How I Run the Project##
Create database
mysql -u root -p
CREATE DATABASE pixeltestdb;
Install dependencies
composer install
Run migrations
php artisan migrate
Start server
php artisan serve
Open in browser
http://localhost:8000

##How the Application Works##
When page loads:
It fetches BTC price from API
Stores it in database
Displays it on UI
Starts a 60-second timer
Every 60 seconds:

Frontend sends request → backend checks:

If 60 seconds passed → fetch new API data
If not → return cached data
Manual update:
Button click triggers request
Same rate limiting logic applies
Tab inactive:
Updates stop
Resume when user comes back
Rate Limiting Logic (Core Part)

This is the most important part of the project.

What I did:
I store last update time in DB
Before calling API:
check time difference (60 sec)
check daily limit (3000)
Real scenario:

If 50,000 users open the site:

First request → API call
All others → cached response

So only 1 API call per minute per symbol

Calculation

If I track 2 symbols:

2 calls/min
120 calls/hour
2880 calls/day

safely under 3000 limit

Error Handling

If API fails:

I return last stored data from DB

So:

UI never breaks
No empty values shown
Testing I Did
Page loads → BTC data visible
Auto update works after 60 sec
Manual update works
API failure → cached data shown