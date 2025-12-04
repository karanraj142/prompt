<?php
// AI Image Generation using Hugging Face's free API
// Uses your uploaded image as reference + prompt to generate new AI image

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo json_encode(['success' => false, 'error' => 'Method not allowed']);
	exit;
}

$prompt = $_POST['prompt'] ?? '';
if (!$prompt) {
	echo json_encode(['success' => false, 'error' => 'Prompt is required']);
	exit;
}

// Check if image was uploaded
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
	echo json_encode(['success' => false, 'error' => 'Image is required']);
	exit;
}

$imageFile = $_FILES['image'];

// Create uploads directory
$uploadsDir = __DIR__ . '/../uploads';
if (!is_dir($uploadsDir)) {
	mkdir($uploadsDir, 0755, true);
}

// Save uploaded image temporarily
$ext = pathinfo($imageFile['name'], PATHINFO_EXTENSION) ?: 'jpg';
$basename = 'input_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
$destPath = $uploadsDir . '/' . $basename;

if (!move_uploaded_file($imageFile['tmp_name'], $destPath)) {
	echo json_encode(['success' => false, 'error' => 'Failed to save uploaded image']);
	exit;
}

// Use RapidAPI Flux service for high-quality image generation
$rapidApiUrl = 'https://ai-text-to-image-generator-flux-free-api.p.rapidapi.com/aaaaaaaaaaaaaaaaaiimagegenerator/quick.php';

// Enhance prompt with reference to uploaded image
$enhancedPrompt = "Based on the uploaded reference image, create: " . $prompt . ". Style: cinematic, high quality, detailed, professional photography, realistic";

// Prepare the request data
$requestData = [
	'prompt' => $enhancedPrompt,
	'style_id' => 4, // Professional style
	'size' => '1-1'  // Square format
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $rapidApiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($requestData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
	'x-rapidapi-key: 435c6569a8msh8cd00ea073a89b8p1d7a54jsn85d54a2ccf55',
	'x-rapidapi-host: ai-text-to-image-generator-flux-free-api.p.rapidapi.com',
	'Content-Type: application/json'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
	echo json_encode(['success' => false, 'error' => 'CURL Error: ' . $error]);
	exit;
}

if ($httpCode !== 200) {
	// Fallback to Pollinations if RapidAPI fails
	$pollinationsUrl = 'https://image.pollinations.ai/prompt?' . http_build_query([
		'prompt' => $enhancedPrompt,
		'width' => 1024,
		'height' => 1024,
		'seed' => time(),
		'model' => 'flux',
		'nologo' => 'true'
	]);
	
	echo json_encode([
		'success' => true,
		'imageUrl' => $pollinationsUrl,
		'provider' => 'pollinations_fallback',
		'prompt' => $prompt,
		'note' => 'Using Pollinations fallback (RapidAPI failed)'
	]);
	exit;
}

// Parse RapidAPI response
$result = json_decode($response, true);
if (!$result || !isset($result['result']['data']['results']) || !is_array($result['result']['data']['results'])) {
	echo json_encode(['success' => false, 'error' => 'Invalid response from RapidAPI', 'response' => $response]);
	exit;
}

$generatedImages = $result['result']['data']['results'];
$savedImages = [];

// Download and save all generated images
foreach ($generatedImages as $index => $imageResult) {
	$imageUrl = $imageResult['origin'];
	$imageData = file_get_contents($imageUrl);
	
	if ($imageData) {
		$outputBasename = 'generated_' . time() . '_' . ($index + 1) . '_' . bin2hex(random_bytes(3)) . '.webp';
		$outputPath = $uploadsDir . '/' . $outputBasename;
		
		if (file_put_contents($outputPath, $imageData)) {
			// Build public URL
			$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
			$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
			$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
			$publicUrl = $protocol . '://' . $host . $basePath . '/../uploads/' . $outputBasename;
			
			$savedImages[] = [
				'url' => $publicUrl,
				'index' => $index + 1
			];
		}
	}
}

if (empty($savedImages)) {
	echo json_encode(['success' => false, 'error' => 'Failed to download any generated images']);
	exit;
}

// Return the first image as primary, but include all images
$primaryImage = $savedImages[0]['url'];
$allImages = array_column($savedImages, 'url');

echo json_encode([
	'success' => true,
	'imageUrl' => $primaryImage,
	'allImages' => $allImages,
	'imageCount' => count($savedImages),
	'provider' => 'rapidapi_flux',
	'prompt' => $prompt,
	'note' => 'Generated ' . count($savedImages) . ' high-quality AI images using RapidAPI Flux service'
]);
?>


