<!-- Implemented by: [FULL NAME] -->

# Tutorial 3, Exercise 7: Live Username Availability Check

## Use case
On the sign-up page, as soon as the user types a username, the page asks the
server (with AJAX) whether this username already exists in the `user_account`
table. A message appears under the field without reloading the page:

- Green: "Username is available."
- Red: "Username is already used."

The request is sent about 400 ms after the user stops typing, or when the user
leaves the field, so the server is not called on every key press.

## What it brings to the user
- Immediate feedback: no need to submit the whole form to discover that the
  username is taken.
- No lost data: the page is not reloaded, so the other fields stay filled in.
- Less frustration: the user can fix the problem while typing.
- The form cannot be submitted while the username is marked as used.

## Technical summary
- Client: `js/username_check.js` (jQuery, `$.ajax`, JSON response).
- Server: `check_username.php` (procedural mysqli, prepared statement, JSON).
- The server-side check in `signup.php` stays in place as the final protection.
