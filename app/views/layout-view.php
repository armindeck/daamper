{{ page_init_copyright }}
<!DOCTYPE html>
<html lang="{{ page_lang }}">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ page_title }}</title>
	<link rel="preload" href="{{ page_favicon }}" as="image">
	<link rel="icon" type="image/png" href="{{ page_favicon }}" sizes="128x128">
	<meta name="description" content="{{ post_fragment }}" />
	<meta property="og:title" content="{{ post_title }}" />
	<meta property="og:description" content="{{ post_fragment }}" />
	<meta property="og:url" content="{{ page_route }}">
	<link rel="canonical" href="{{ page_route }}">
	<meta property="og:image" content="{{ post_thumbnail }}" />
	<meta property="og:type" content="website">
	<meta property="og:site_name" content="{{ page_name }}" />
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="{{ post_title }}">
	<meta name="twitter:description" content="{{ post_fragment }}">
	<meta name="twitter:image" content="{{ post_thumbnail }}">
	<meta name="keywords" content="{{ page_keywords }}">
	{{ page_css }}
	{{ page_scripts }}
</head>
<body data-theme="{{ body_data_theme }}">
	{{ render_main }}
</body>
</html>