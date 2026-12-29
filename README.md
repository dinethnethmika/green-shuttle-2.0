<h1 align="center">Green Shuttle 2.0</h1>

<p align="center">
  <strong>University shuttle booking for students, drivers and campus transport teams</strong><br />
  PHP · MySQL / MariaDB · JavaScript · PHPMailer
</p>

<p align="center">
  <a href="#a-trip-through-green-shuttle">Walkthrough</a> ·
  <a href="#version-comparison">Compare versions</a> ·
  <a href="#run-a-local-demo">Run locally</a> ·
  <a href="https://github.com/dinethnethmika/green-shuttle">Original project</a>
</p>

Students can search for a campus shuttle, check the fare and reserve a seat. Drivers see who’s riding today and how many seats are left. Administrators review driver applications, assign routes and schedule special trips.

![Student dashboard with upcoming trips, booking history and a route search by origin, destination and date](docs/screenshots/student.png)

## What's new in v2.0

- **Driver applications.** Drivers can apply to join the fleet. An administrator reviews each application and assigns an official route on approval.
- **Ticket confirmation.** Students see the bus, fare and travel date together before confirming. Each booking gets a ticket code.
- **Trip history and feedback.** Students can find an active booking, look up a cancellation or rate a driver after a completed trip.

## A trip through Green Shuttle

| Confirm a ticket | Check today’s passengers | Approve a driver |
| :---: | :---: | :---: |
| [![Student reviews a fare of Rs. 200 and two payment choices](docs/screenshots/checkout.png)](docs/screenshots/checkout.png) | [![Driver sees three confirmed passengers and 21 seats available](docs/screenshots/driver.png)](docs/screenshots/driver.png) | [![Administrator reviews a driver application and selects a route](docs/screenshots/approvals.png)](docs/screenshots/approvals.png) |

*These screenshots use fictional accounts and trips. Select an image to see the full screen.*

1. In a student account, choose the departure point, destination and travel date, then select **Search**.
2. Choose a shuttle, select **Book & Pay** and check the fare. Select **Pay Cash to Driver** to create a reservation and receive a ticket code.
3. For a trip booked for today, sign in as the assigned driver. Check the passenger list and remaining seats.
4. Back in the student account, open **Booking History** to cancel an active reservation or rate a driver from a past trip.

> [!NOTE]
> **Pay Online (Card)** simulates a payment by recording a status. No card is charged. Cash bookings are recorded as unpaid.

## Version comparison

| Feature | [Green Shuttle (v1.0)](https://github.com/dinethnethmika/green-shuttle) | Green Shuttle 2.0 |
| --- | --- | --- |
| Driver onboarding | An administrator adds drivers directly. | Drivers can apply and wait for an administrator to assign a route. |
| Booking | Students reserve a seat from a route or event page. | Students review the fare, select a payment method and receive a ticket code. |
| Upcoming trips | The home page lists rides and departure times. | A dedicated page adds driver names and links to call them. |
| Booking history | Confirmed and cancelled trips share a page. | Active, completed and cancelled trips have separate views. |
| Feedback | Bus listings display existing ratings. | Students can submit or update a driver rating after a trip. |

Both versions support regular shuttles, event rides, cancellations, passenger lists and seat counts.

## Run a local demo

Use PHP 8 with MySQLi and a local MySQL or MariaDB server. The walkthrough was tested with PHP 8.1 and MariaDB 10.4.

1. Clone the project inside your local web directory, such as `htdocs` in XAMPP.

   ```bash
   git clone https://github.com/dinethnethmika/green-shuttle-2.0.git
   ```

2. Start Apache and MySQL. Create an empty database named `green_shuttle_db` and import [the sample database](db/green_shuttle_db.sql) using phpMyAdmin.
3. Check the local connection settings in [db.php](db.php). To try bookings without sending email, leave the `PHPMailer` directory out of your local demo copy.
4. Open [the local sign-in page](http://localhost/green-shuttle-2.0/login.php). The sample database includes one account for each role in the `students`, `drivers` and `admins` tables.

Use fictional data for this university project. The public copy includes a placeholder for the mail password. Keep real account details and mail credentials out of Git.

## Explore the code

| Workflow | Source |
| --- | --- |
| Find a route and check seat availability | [Student dashboard](student_home.php) · [Bus list](bus_list.php) |
| Confirm a booking and display the ticket | [Fare review](payment.php) · [Reservation](booking_action.php) · [Confirmation](booking_success.php) |
| Register a driver and assign a route | [Application](register_driver.php) · [Admin review](admin_approvals.php) |
| Check the passenger list | [Driver dashboard](driver_dashboard.php) |
| Review a completed trip | [Past bookings](history_completed.php) · [Driver ratings](rate_driver.php) |

## Project history

Green Shuttle began as a [university team project](https://github.com/dinethnethmika/green-shuttle). The original team shared the work.

- **P.K.D. Nethmika** worked on the backend, database design and email integration.
- **A.D.G.Y. Ranawaka** worked on the frontend, user experience and documentation.
