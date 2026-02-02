<!-- markdownlint-disable MD013 -->

# Send Bulk SMS Messages with PHP and Twilio

This application demonstrates how to send bulk SMS in a PHP application using Twilio, where the recipients' phone numbers are stored in a SQLite database.
When the application's default route is requested, the recipients' phone numbers are retrieved from the application's SQLite database, and sent an SMS using Twilio's Programmable Messaging API.

## Key Facts

- [Why use a short code instead of a long code?](https://help.twilio.com/articles/223134587-Why-use-a-short-code-instead-of-a-long-code-)
- [What is a Long Code?](https://www.twilio.com/docs/glossary/what-long-code-phone-number)

Here is an example of the difference between a Long Code and a Short Code.

| Long Code    | Short Code                |
| ------------ | ------------------------- |
| +14155552671 | 894546 (Spells: "TWILIO") |

## Prerequisites

You'll need the following to use the application:

- A Twilio account with a phone number that can receive phone calls.
  [Sign up for free today][try-twilio] if you don't have an account.
- PHP 8.4 or above
- [SQLite's Command Line Shell][sqlite-command-line-shell] or an equivalent tool
- [Composer][composer] installed globally
- [Curl][curl] or an alternative, such as [Resterm][resterm]
- An active phone number that can receive SMS
- Your preferred code editor or IDE
- Some terminal experience is helpful, though not required

## Quick Start

To set up the application, wherever you store your PHP apps, run the following commands:

```bash
git clone git@github.com:settermjd/send-bulk-sms-messages-with-php-and-twilio.git
cd send-bulk-sms-messages-with-php-and-twilio
cp -v .env.example .env
composer install
composer serve
```

The commands above, if you're not familiar:

- Clone the code locally to a directory named _send-bulk-sms-messages-with-php-and-twilio_
- Change into that directory
- Copy the example Dotenv file, _.env.example_, as _.env_
- Install PHP's dependencies using Composer.
- Start the application using PHP's built-in web server, listening on port 8080

### Set the required environment variables

Open [the Twilio Console][twilio-console] in your browser of choice, and copy the **Account SID**, **Auth Token**, and **phone number** from the **Account Info**, as you can see in the screenshot below.

![The Twilio Console's Account Info panel, with the Account SID and My Twilio phone number field's redacted.](./docs/images/twilio-console-account-info-panel-shorter.png)

Then, set the copied values as the values of `TWILIO_ACCOUNT_SID`, `TWILIO_AUTH_TOKEN`, and `TWILIO_PHONE_NUMBER`, respectively, in _.env_.

### Set up the application's SQLite database

The last thing to do, before testing the application, is to set up the application's SQLite database and store your number in the application's database, and perhaps phone numbers of some friends.
That way, the application has phone numbers to send SMS to.

In the application's top-level directory, run the command below to use SQLite's Command Line Shell to set up the database.

```bash
sqlite3 data/database.sqlite3 < data/dump.sql
```

> [!TIP]
> Use a different database tool if that's what you'd prefer.

Then, add your phone number to the recipients table in the SQLite database by running the query below — after replacing "\<Your Phone Number\>" with your phone number.

```sql
INSERT INTO recipients(phone_number) VALUES("<Your Phone Number>");
```

## Test the application

To test the application, use a tool such as [curl][curl] or [Resterm][resterm] to make a request to <http://localhost:8080>.
You should then receive

## Contributing

If you want to contribute to the project, whether you have found issues with it or just want to improve it, here's how:

- [Issues][github-issues]: ask questions and submit your feature requests, bug reports, etc
- [Pull requests][github-prs]: send your improvements

## License

[MIT][mit-license]

## Disclaimer

No warranty expressed or implied. Software is as is.

<!-- Links -->

[composer]: https://getcomposer.org
[curl]: https://curl.se
[github-issues]: https://github.com/settermjd/send-bulk-sms-messages-with-php-and-twilio/issues
[github-prs]: https://github.com/settermjd/send-bulk-sms-messages-with-php-and-twilio/pulls
[mit-license]: http://www.opensource.org/licenses/mit-license.html
[resterm]: https://github.com/unkn0wn-root/resterm
[sqlite-command-line-shell]: https://sqlite.org/cli.html
[try-twilio]: https://twilio.com/try-twilio
[twilio-console]: https://console.twilio.com

<!-- markdownlint-enable MD013 -->
