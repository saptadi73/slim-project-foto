<?php
require_once __DIR__ . '/bootstrap/app.php';
use App\Services\MemberService;

echo "=== MEMBER TEST ===\n\n";

// Test 1: Register member
echo "Test 1: Register Member\n";
$result = MemberService::create(
    'John Doe',
    'john@example.com',
    'password123',
    '081234567890',
    'Jl. Sudirman No. 123',
    'Jakarta',
    'DKI Jakarta',
    '12345'
);
echo "Result: " . json_encode($result, JSON_PRETTY_PRINT) . "\n\n";

// Test 2: Register another member
echo "Test 2: Register Another Member\n";
$result2 = MemberService::create(
    'Jane Smith',
    'jane@example.com',
    'password456',
    '081987654321',
    'Jl. Merdeka No. 456',
    'Bandung',
    'Jawa Barat',
    '40123'
);
echo "Result: " . json_encode($result2, JSON_PRETTY_PRINT) . "\n\n";

// Test 3: Try duplicate email
echo "Test 3: Try Duplicate Email (should fail)\n";
$result3 = MemberService::create(
    'Another John',
    'john@example.com',
    'password789'
);
echo "Result: " . json_encode($result3, JSON_PRETTY_PRINT) . "\n\n";

// Test 4: Get all members
echo "Test 4: Get All Members\n";
$members = MemberService::getAll();
echo "Total Members: " . count($members) . "\n";
foreach ($members as $member) {
    echo "- ID: {$member['id']}, Name: {$member['nama']}, Email: {$member['email']}\n";
}
echo "\n";

// Test 5: Find member by email
echo "Test 5: Find Member by Email\n";
$member = MemberService::findByEmail('john@example.com');
echo "Found: " . json_encode($member, JSON_PRETTY_PRINT) . "\n\n";

// Test 6: Login with correct password
echo "Test 6: Login with Correct Password\n";
$loginResult = MemberService::login('john@example.com', 'password123');
echo "Result: " . json_encode($loginResult, JSON_PRETTY_PRINT) . "\n\n";

// Test 7: Login with wrong password
echo "Test 7: Login with Wrong Password (should fail)\n";
$loginResult2 = MemberService::login('john@example.com', 'wrongpassword');
echo "Result: " . json_encode($loginResult2, JSON_PRETTY_PRINT) . "\n\n";

// Test 8: Login with non-existent email
echo "Test 8: Login with Non-existent Email (should fail)\n";
$loginResult3 = MemberService::login('nonexistent@example.com', 'password123');
echo "Result: " . json_encode($loginResult3, JSON_PRETTY_PRINT) . "\n\n";

// Test 9: Get member by ID
if ($member && isset($member['id'])) {
    echo "Test 9: Get Member by ID\n";
    $foundMember = MemberService::findById($member['id']);
    echo "Result: " . json_encode($foundMember, JSON_PRETTY_PRINT) . "\n\n";
}

// Test 10: Update member
if ($member && isset($member['id'])) {
    echo "Test 10: Update Member\n";
    $updateResult = MemberService::update($member['id'], [
        'nama' => 'John Doe Updated',
        'no_hp' => '089876543210'
    ]);
    echo "Result: " . json_encode($updateResult, JSON_PRETTY_PRINT) . "\n\n";
}

// Test 11: Change password
if ($member && isset($member['id'])) {
    echo "Test 11: Change Password\n";
    $changeResult = MemberService::changePassword(
        $member['id'],
        'password123',
        'newpassword123'
    );
    echo "Result: " . json_encode($changeResult, JSON_PRETTY_PRINT) . "\n\n";
}

// Test 12: Login with new password
echo "Test 12: Login with New Password\n";
$newLoginResult = MemberService::login('john@example.com', 'newpassword123');
echo "Result: " . json_encode($newLoginResult, JSON_PRETTY_PRINT) . "\n\n";

// Test 13: Search member
echo "Test 13: Search Member (keyword: 'john')\n";
$searchResult = MemberService::search('john');
echo "Found: " . count($searchResult) . " members\n";
foreach ($searchResult as $member) {
    echo "- {$member['nama']} ({$member['email']})\n";
}
echo "\n";

// Test 14: Paginated results
echo "Test 14: Get Paginated Members\n";
$paginated = MemberService::getPaginated(1, 10);
echo "Result: " . json_encode($paginated, JSON_PRETTY_PRINT) . "\n";
