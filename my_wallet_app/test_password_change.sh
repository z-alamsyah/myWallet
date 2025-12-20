#!/bin/bash

echo "=== Testing Password Change Functionality ==="
echo

# Step 1: Get login page to extract CSRF token
echo "Getting CSRF token..."
CSRF_TOKEN=$(curl -s http://localhost:8000/login | grep -o 'name="_token" value="[^"]*' | sed 's/.*value="\([^"]*\)".*/\1/')

if [ -z "$CSRF_TOKEN" ]; then
    echo "ERROR: Could not extract CSRF token"
    exit 1
fi

echo "CSRF Token: $CSRF_TOKEN"

# Step 2: Login to get session
echo "Logging in..."
LOGIN_RESPONSE=$(curl -s -c cookies.txt -b "XSRF-TOKEN=$CSRF_TOKEN" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "email=john@example.com&password=password&_token=$CSRF_TOKEN" \
  http://localhost:8000/login)

if echo "$LOGIN_RESPONSE" | grep -q "Redirecting"; then
    echo "✅ Login successful"
else
    echo "❌ Login failed"
    exit 1
fi

# Step 3: Get profile edit page with authenticated session
echo "Getting profile edit page..."
PROFILE_RESPONSE=$(curl -s -c cookies.txt http://localhost:8000/profile/edit)

if echo "$PROFILE_RESPONSE" | grep -q "Ubah Kata Sandi"; then
    echo "✅ Profile page accessible with Indonesian translations"
else
    echo "❌ Profile page not accessible"
    exit 1
fi

# Step 4: Extract new CSRF token for password change
echo "Getting new CSRF token for password change..."
NEW_CSRF_TOKEN=$(curl -s -c cookies.txt http://localhost:8000/profile/edit | grep -o 'name="_token" value="[^"]*' | sed 's/.*value="\([^"]*\)".*/\1/')

if [ -z "$NEW_CSRF_TOKEN" ]; then
    echo "ERROR: Could not extract new CSRF token"
    exit 1
fi

echo "New CSRF Token: $NEW_CSRF_TOKEN"

# Step 5: Test password change
echo "Testing password change..."
PASSWORD_RESPONSE=$(curl -s -c cookies.txt -b "XSRF-TOKEN=$NEW_CSRF_TOKEN" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "_method=PUT&current_password=password&password=newpassword123&password_confirmation=newpassword123&_token=$NEW_CSRF_TOKEN" \
  http://localhost:8000/profile/password)

if echo "$PASSWORD_RESPONSE" | grep -q "Redirecting"; then
    echo "✅ Password change successful"
else
    echo "❌ Password change failed"
    echo "Response: $PASSWORD_RESPONSE"
    exit 1
fi

echo "=== Test Complete ==="