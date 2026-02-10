<?php
if (isset($_GET['file'])) {
    // Decode the URL
    $file_url = urldecode(trim($_GET['file'])); 

    // Validate the URL
    if (filter_var($file_url, FILTER_VALIDATE_URL)) {
        // Extract file path and ensure it is a valid domain
        $parsed_url = parse_url($file_url);

        // Check if the host matches your domain
        if ($parsed_url['host'] === '3sprotect.com') {
            // Check if the file exists at the given URL
            $headers = @get_headers($file_url);
            if ($headers && strpos($headers[0], '200') !== false) {
                // Get file content
                $file_content = file_get_contents($file_url);
                if ($file_content !== false) {
                    // Get MIME type
                    $mime = mime_content_type($file_url);

                    // Extract filename
                    $filename = basename($parsed_url['path']);

                    // Set headers for file download
                    header('Content-Type: ' . $mime);
                    header('Content-Disposition: attachment; filename="' . $filename . '"');
                    header('Content-Length: ' . strlen($file_content));
                    header('Pragma: no-cache');
                    header('Expires: 0');

                    // Output the file content
                    echo $file_content;
                    exit;
                } else {
                    die('Failed to fetch the file content.');
                }
            } else {
                die('File not found at the specified URL.');
            }
        } else {
            die('Invalid host. The file URL must belong to 3sprotect.com.');
        }
    } else {
        die('Invalid file URL.');
    }
} else {
    die('No file specified.');
}
?>
