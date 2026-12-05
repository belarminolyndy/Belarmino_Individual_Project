# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_AUTH_TOKEN}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Log in using POST /api/v1/auth/login and copy the access_token from the response. Use this token as a Bearer Token.
