<?php
// Moritech Cyberspace - Firebase Helper Functions
// Used server-side for admin verification only

/**
 * Verify Firebase ID token from client
 * Returns user data if valid, false if not
 */
function verifyFirebaseToken($idToken)
{
    try {

        require __DIR__ . '/vendor/autoload.php';

        $factory = (new \Kreait\Firebase\Factory)
            ->withServiceAccount(__DIR__ . 'core/firebase-credentials.json');

        $auth = $factory->createAuth();

        $verifiedIdToken = $auth->verifyIdToken($idToken);

        $uid = $verifiedIdToken->claims()->get('sub');

        return [
            'success' => true,
            'uid' => $uid,
            'decodedToken' => $verifiedIdToken
        ];

    } catch (\Exception $e) {

        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }

}

/**
 * Check if a Firebase UID is an admin
 */
function isAdmin($firebaseUid) {
    return in_array($firebaseUid, ADMIN_UIDS);
}

/**
 * Get admin UIDs from database (for dynamic admin management)
 */
function getAdminUids() {
    global $pdo;
    $stmt = $pdo->query("SELECT firebase_uid FROM admin_users WHERE status = 'active'");
    $uids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    return array_merge(ADMIN_UIDS, $uids);
}
?>