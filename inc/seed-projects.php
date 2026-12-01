<?php
/**
 * Original project entries.
 *
 * Created once, and only when a slug does not already exist, so later edits are kept.
 * Do not add a phone number or any fact that is not in the content reference.
 *
 * @package Hanshvee_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turn plain or pre-approved paragraphs into block markup.
 *
 * @param array<int, array<string, string>> $paragraphs Paragraphs with a text or html key.
 * @return string
 */
function hanshvee_project_content_blocks( $paragraphs ) {
	$blocks = '';

	foreach ( $paragraphs as $paragraph ) {
		if ( isset( $paragraph['html'] ) ) {
			$inner = wp_kses_post( $paragraph['html'] );
		} else {
			$inner = esc_html( $paragraph['text'] );
		}

		$blocks .= "<!-- wp:paragraph -->\n<p>{$inner}</p>\n<!-- /wp:paragraph -->\n\n";
	}

	return $blocks;
}

/**
 * Portfolio projects, in home-page order.
 *
 * @return array<int, array<string, mixed>>
 */
function hanshvee_project_definitions() {
	$carbon = '<a href="' . esc_url( 'https://carbonintensity.org.uk/' ) . '">GB Carbon Intensity API</a>';

	return array(
		array(
			'slug'       => 'veeportfolio',
			'menu_order' => 1,
			'title'      => 'VeePortfolio — Personal Portfolio Website',
			'excerpt'    => 'Frontend development',
			'summary'    => 'Interactive personal portfolio showcasing professional achievements, skills, interests and contact information. Features customized CSS, JavaScript interactivity, intuitive navigation and modular frontend assets.',
			'tech_stack' => 'HTML, CSS, JavaScript, Git, Vercel',
			'github_url' => 'https://github.com/Hanshvee/VeePortfolio',
			'demo_url'   => 'https://vee-portfolio.vercel.app/',
			'metrics'    => '',
			'paragraphs' => array(
				array(
					'text' => 'Interactive personal portfolio showcasing professional achievements, skills, interests and contact information. Features customized CSS, JavaScript interactivity, intuitive navigation and modular frontend assets.',
				),
			),
		),
		array(
			'slug'       => 'ecowatt-ai',
			'menu_order' => 2,
			'title'      => 'EcoWatt AI — AI-Powered Energy Scheduling Platform',
			'excerpt'    => 'MarinaHacks 2026 • Social Good • Solo project',
			'summary'    => 'Full-stack application helping households identify cleaner periods for flexible appliance use. React frontend with reusable components, interactive visualizations and simplified navigation; FastAPI backend integrates GB Carbon Intensity API data, XGBoost forecasting and optimization. Data provider: https://carbonintensity.org.uk/',
			'tech_stack' => 'React, JavaScript, CSS, Vite, Python, FastAPI, REST APIs, XGBoost, Google OR-Tools, Pytest, Render',
			'github_url' => 'https://github.com/Hanshvee/EcoWatt-AI',
			'demo_url'   => 'https://ecowatt-ai-pnki.onrender.com/',
			'metrics'    => 'Development highlights: 180 days of training data, half-hour forecasts, national and London regional data, 17 API tests passed during development.',
			'paragraphs' => array(
				array(
					'text' => 'Full-stack application helping households identify cleaner periods for flexible appliance use. React frontend with reusable components, interactive visualizations and simplified navigation; FastAPI backend integrates GB Carbon Intensity API data, XGBoost forecasting and optimization.',
				),
				array(
					'html' => 'Data provider: ' . $carbon,
				),
			),
		),
		array(
			'slug'       => 'llm-semantic-cache-engine',
			'menu_order' => 3,
			'title'      => 'LLM Semantic Cache Engine',
			'excerpt'    => '',
			'summary'    => 'Asynchronous LLM inference backend with a two-level Redis–Qdrant cache to reduce redundant requests. Uses exact matching and vector similarity search with 384-dimensional Sentence Transformer embeddings and configurable similarity threshold.',
			'tech_stack' => 'Python, FastAPI, Groq, GPT-OSS-20B, Sentence Transformers, Redis, Qdrant, Docker, Pydantic, Swagger UI, Pytest',
			'github_url' => 'https://github.com/Hanshvee/llm-semantic-cache-engine',
			'demo_url'   => '',
			'metrics'    => 'Reported local benchmarks: 8.05 ms exact-cache latency; 620.22 ms semantic-cache latency; 97.12% example similarity against an 85% threshold; 1,291 automated tests executed; 75.53% code coverage.',
			'paragraphs' => array(
				array(
					'text' => 'Asynchronous LLM inference backend with a two-level Redis–Qdrant cache to reduce redundant requests. Uses exact matching and vector similarity search with 384-dimensional Sentence Transformer embeddings and configurable similarity threshold.',
				),
			),
		),
		array(
			'slug'       => 'api-rate-limiter',
			'menu_order' => 4,
			'title'      => 'Distributed API Rate Limiter',
			'excerpt'    => '',
			'summary'    => 'Distributed backend managing request quotas and traffic bursts using Token Bucket and atomic Redis/Lua operations. Three asynchronous microservices, circuit breaker and retry mechanisms, performance tests and automated CI/CD.',
			'tech_stack' => 'Java, Spring Boot, Spring WebFlux, Spring Cloud Gateway, Redis, Lua, Resilience4j, Maven, Docker, k6, GitHub Actions',
			'github_url' => 'https://github.com/Hanshvee/api-rate-limiter',
			'demo_url'   => '',
			'metrics'    => 'Reported benchmarks: 79.40 requests/sec; 10.27 ms average latency; 17.75 ms P95 latency.',
			'paragraphs' => array(
				array(
					'text' => 'Distributed backend managing request quotas and traffic bursts using Token Bucket and atomic Redis/Lua operations. Three asynchronous microservices, circuit breaker and retry mechanisms, performance tests and automated CI/CD.',
				),
			),
		),
		array(
			'slug'       => 'kabaddistrive',
			'menu_order' => 5,
			'title'      => 'KabaddiStrive — Kabaddi League Database',
			'excerpt'    => '',
			'summary'    => 'Relational database system managing teams, players, matches, courts, roles and performance statistics using SQL joins, aggregate queries, functions, cursors and triggers.',
			'tech_stack' => 'PostgreSQL, SQL, PL/pgSQL',
			'github_url' => 'https://github.com/Hanshvee/KabaddiStrive',
			'demo_url'   => '',
			'metrics'    => '',
			'paragraphs' => array(
				array(
					'text' => 'Relational database system managing teams, players, matches, courts, roles and performance statistics using SQL joins, aggregate queries, functions, cursors and triggers.',
				),
			),
		),
	);
}
