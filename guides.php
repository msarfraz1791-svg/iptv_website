
<?php
include 'includes/header.php';

$guides = [

    'firestick' => [
        'title' => 'Amazon Firestick Installation Guide',
        'steps' => [
            'Connect your Amazon Firestick to your TV.',
            'Connect your Firestick to the internet.',
            'Open the Search option.',
            'Search for and install the Downloader app.',
            'Open the Downloader app.',
            'Enter Downloader code 1770788.',
            'Verify the download source before installing the file.',
            'Open the Sky Glass app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ],

    'android-tv' => [
        'title' => 'Android TV Installation Guide',
        'steps' => [
            'Connect your Android TV to the internet.',
            'Open the Google Play Store.',
            'Search for the Sky Glass app.',
            'Install the app only if it is available from a verified official source and compatible with your device.',
            'Open the app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ],

    'android-box' => [
        'title' => 'Android TV Box Installation Guide',
        'steps' => [
            'Connect your Android TV Box to the internet.',
            'Open the Google Play Store.',
            'Search for the Sky Glass app.',
            'Install the app only if it is available from a verified official source and compatible with your device.',
            'Open the app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ],

    'nvidia' => [
        'title' => 'NVIDIA Shield Installation Guide',
        'steps' => [
            'Connect your NVIDIA Shield to your TV.',
            'Connect your device to the internet.',
            'Open the Google Play Store.',
            'Search for the Sky Glass app.',
            'Install the app only if it is available from a verified official source.',
            'Open the app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ],

    'onn' => [
        'title' => 'ONN TV Installation Guide',
        'steps' => [
            'Connect your ONN TV to the internet.',
            'Open the Google Play Store.',
            'Search for the Sky Glass app.',
            'Install the app only if it is available from a verified official source.',
            'Open the Sky Glass app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ],

    'roku' => [
        'title' => 'Roku TV Installation Guide',
        'steps' => [
            'Connect your Roku TV to the internet.',
            'Open the Roku Channel Store.',
            'Check whether an authorized compatible Sky Glass app is available.',
            'If available, install and open the app.',
            'Follow the app login instructions.',
            'After your order is confirmed, use the login details provided by our support team.'
        ],
        'note' => 'Downloader code 1770788 is intended for the Firestick guide. Do not use it on Roku TV. App availability and compatibility depend on Roku OS and the official Roku Channel Store.'
    ],

    'android-phone' => [
        'title' => 'Android Smartphone Installation Guide',
        'steps' => [
            'Connect your Android smartphone to the internet.',
            'Open the Google Play Store.',
            'Search for the Sky Glass app.',
            'Install the app only if it is available from a verified official source.',
            'Open the Sky Glass app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ],

    'iphone' => [
        'title' => 'iPhone Installation Guide',
        'steps' => [
            'Connect your iPhone to the internet.',
            'Open the Apple App Store.',
            'Search for the Sky Glass app.',
            'Install the app only if it is available from a verified official source.',
            'Open the Sky Glass app.',
            'After your order is confirmed, enter the Username, Password and Server URL received through WhatsApp.',
            'Complete the login process.'
        ]
    ]

];

$device = $_GET['device'] ?? '';
?>

<?php if (isset($guides[$device])): ?>

<section class="page-section">

    <h1><?php echo htmlspecialchars($guides[$device]['title']); ?></h1>

    <h2>Installation Steps</h2>

    <ol>
        <?php foreach ($guides[$device]['steps'] as $step): ?>
            <li><?php echo htmlspecialchars($step); ?></li>
        <?php endforeach; ?>
    </ol>

    <?php if (isset($guides[$device]['note'])): ?>
        <p>
            <strong>Important Note:</strong>
            <?php echo htmlspecialchars($guides[$device]['note']); ?>
        </p>
    <?php endif; ?>

    <a href="devices.php" class="btn-primary">
        Back to Supported Devices
    </a>

</section>

<?php else: ?>

<section class="page-section">

    <h1>Device Installation Guides</h1>

    <p>Select your device to view its installation instructions.</p>

    <div class="device-container">

        <?php
        $deviceNames = [
            'firestick' => 'Amazon Firestick',
            'android-tv' => 'Android TV',
            'android-box' => 'Android TV Box',
            'nvidia' => 'NVIDIA Shield',
            'onn' => 'ONN TV',
            'roku' => 'Roku TV',
            'android-phone' => 'Android Smartphone',
            'iphone' => 'iPhone'
        ];

        foreach ($deviceNames as $key => $name):
        ?>

            <a
                href="guides.php?device=<?php echo urlencode($key); ?>"
                class="device-card"
                style="display:block; text-decoration:none; color:inherit;"
            >
                <h2><?php echo htmlspecialchars($name); ?></h2>
                <p>View Installation Guide →</p>
            </a>

        <?php endforeach; ?>

    </div>

</section>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
