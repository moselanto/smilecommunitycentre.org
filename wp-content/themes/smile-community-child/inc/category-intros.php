<?php
/**
 * Category archive introductions (2.59.0).
 *
 * Bing flagged the topic archives as thin. Each category in the live sitemap
 * gets a short introduction with links to the relevant pages. It is used only
 * when the term's own description is empty, so anything typed into
 * Posts > Categories by the centre always wins. Nothing is written to the
 * database.
 *
 * @package SmileCommunity
 */

defined( 'ABSPATH' ) || exit;

/**
 * Introductions keyed by category slug.
 *
 * @return array
 */
function smile_category_intros() {
	static $map = null;
	if ( null === $map ) {
		$map = (array) apply_filters(
			'smile_category_intros',
			array(
			'guides' => __( 'Our guides answer the practical questions people ask before they support a children’s home in Kenya. They explain how children’s homes in Nairobi work, how children are placed, how to give safely and what to check before you visit or volunteer. Each guide is written by Smile Community Centre Children’s Home in Soweto, Kayole, from our own experience of caring for orphaned and vulnerable children. If you cannot find the answer you need here, our <a href="/faq-page/">frequently asked questions</a> cover visiting, giving, volunteering and child protection, and our guide to our <a href="/childrens-home-in-nairobi/">children’s home in Nairobi</a> explains who we are and how we work. You can also read <a href="/our-goals/">our mission, vision and objectives</a>.', 'smile-community' ),
			'orphanages' => __( 'Articles in this topic explain what orphanages and children’s homes are, how they differ, and how they fit into Kenya’s care reform, which puts family-based care first wherever it is safe. Smile Community Centre is a community children’s home in Soweto, Kayole, Nairobi, caring for orphaned and vulnerable children referred to us by children’s officers, chiefs, police and social workers. We take part in reuniting children with capable family members where it is safe, and we do not arrange adoptions. Read how children come to us on our <a href="/child-care-and-shelter/">child care and shelter</a> page, how we keep them safe on our <a href="/safeguarding/">safeguarding</a> page, or read our guide to our <a href="/childrens-home-in-nairobi/">children’s home in Nairobi</a>.', 'smile-community' ),
			'mental-health' => __( 'Children who have lost parents or faced neglect and family conflict often carry that experience with them. Stories and guides in this topic look at children’s mental health and emotional wellbeing, and at how counselling, a steady routine and caring adults help children heal. At Smile Community Centre in Soweto, Kayole, Nairobi, guidance and counselling are part of daily care, and we refer teenagers, young people and women for further support where they need it. Learn more on our <a href="/health-and-wellbeing/">health and wellbeing</a> page, see how sport and play build confidence on our <a href="/sports/">sports and recreation</a> page, or read <a href="/our-goals/">our objectives</a>.', 'smile-community' ),
			'the-world' => __( 'This topic gathers stories that look beyond our own neighbourhood: global issues that affect children, international days, and the ideas that connect a children’s home in Nairobi with people around the world. Exchange with local, national and international organisations, to build capacity and share ideas and culture, is one of the ten objectives of Smile Community Centre in Soweto, Kayole. You do not need to be in Kenya to make a difference to the children in our care. To find out how you can help from wherever you are, visit our <a href="/donate/">donation page</a> or <a href="/partner-with-us/">partner with us</a>, and read <a href="/our-goals/">our mission and objectives</a>.', 'smile-community' ),
			'volunteers' => __( 'Stories in this topic are about the people who give their time to the children at Smile Community Centre in Soweto, Kayole, Nairobi: tutors, mentors, coaches, volunteer doctors and visiting groups. Volunteering at a children’s home carries real responsibility, so every volunteer and visitor follows our safeguarding rules, including no photographs or videos of the children without the centre’s permission. Volunteer opportunities are considered periodically. To find out how to take part, visit our <a href="/volunteer/">volunteer page</a> or our guide to <a href="/volunteer-at-childrens-home-nairobi/">volunteering and visiting a children’s home in Nairobi</a>, and read our <a href="/safeguarding/">safeguarding commitment</a>.', 'smile-community' ),
			'community' => __( 'Smile Community Centre began as one woman’s work with her neighbours, and the community of Soweto and Kayole in Nairobi’s Eastlands is still at the heart of what we do. Stories in this topic cover life in the neighbourhood around our home in Mzesa, seasonal feeding days for children, outreach to widows and single parents, and the local partners we work with, from children’s officers and chiefs to churches and schools. Read why we work here on our <a href="/about-us/">about us</a> page, see how our seasonal feeding days for children work on our <a href="/feeding-program/">feeding programme</a> page, or find ways to <a href="/get-involved/">get involved</a>.', 'smile-community' ),
			'charity' => __( 'Stories and guides in this topic are about giving: how charity reaches children in Kenya, how to check a charity or children’s home before you donate, and what your support makes possible at Smile Community Centre in Soweto, Kayole, Nairobi. Gifts help with meals, clean water, school costs and medical care, and donations of food, school items and sports equipment are welcome by arrangement. Please give only through the official details shown on our website. Visit our <a href="/donate/">donation page</a>, see <a href="/our-impact/">what support achieves</a>, or read our guide to <a href="/donate-to-childrens-home-kenya/">donating to a children’s home in Kenya</a>.', 'smile-community' ),
			'education' => __( 'Education is how children at Smile Community Centre build a different future. Stories in this topic follow children’s schooling, from their first days in uniform to secondary school, and look at the challenges children in Nairobi’s informal settlements face in getting an education. Every child in our care in Soweto, Kayole goes to school, and our education programme helps with fees, uniforms, books and learning materials through primary and secondary school. Read more on our <a href="/education-program/">education programme</a> page, in our guide to <a href="/sponsor-childrens-education-kenya/">supporting a child’s education in Kenya</a>, or see how education fits <a href="/our-goals/">our goals</a>.', 'smile-community' ),
			'children' => __( 'This topic brings together stories about the children at the heart of Smile Community Centre, a children’s home in Soweto, Kayole, Nairobi, and about the needs of orphaned and vulnerable children in Kenya more widely. To protect them, we never publish children’s names, case histories or identifying details. Each child in our care receives shelter, daily meals, schooling, medical care and the chance to play. Learn how we care for children on <a href="/our-programmes/">our programmes</a> page, how children come to us on the <a href="/child-care-and-shelter/">child care and shelter</a> page, and how we protect them on our <a href="/safeguarding/">safeguarding</a> page.', 'smile-community' ),
			'orphanages-in-nairobi' => __( 'Looking for an orphanage or children’s home in Nairobi to visit or support? Articles in this topic explain how children’s homes in Nairobi work, how children are placed by the authorities, and what to check before you visit, volunteer or donate. Smile Community Centre is a children’s home in Mzesa, Soweto, Kayole, in Nairobi’s Eastlands, caring for orphaned and vulnerable children. Visits are by arrangement only, so please contact the centre first. Read our guide to our <a href="/childrens-home-in-nairobi/">children’s home in Nairobi</a>, find our location and details on the <a href="/contact-us/">contact page</a>, or learn about <a href="/child-care-and-shelter/">child care and shelter</a>.', 'smile-community' ),
			'family' => __( 'Every child deserves to grow up safe and loved. Stories in this topic look at family life, the pressures facing families in Nairobi’s informal settlements, and how families can be supported to stay together. In line with the Government of Kenya’s care reform, Smile Community Centre in Soweto, Kayole takes part in reuniting children with capable family members wherever it is safe, and reaches children in the neighbourhood through seasonal feeding days and supports widows and single parents through outreach. Read about our family-first approach on the <a href="/child-care-and-shelter/">child care and shelter</a> page, our <a href="/feeding-program/">feeding programme</a> and <a href="/our-goals/">our goals</a>.', 'smile-community' ),
			'announcements' => __( 'News and announcements from Smile Community Centre Children’s Home in Soweto, Kayole, Nairobi: updates from the home, events, appeals and changes that our supporters, partners and neighbours should know about. When there is a particular need, such as food for a children’s feeding day or school items for a new term, we may share it here. For a picture of where help is needed, visit <a href="/our-programmes/">our programmes</a> page, see how to <a href="/donate/">give by M-Pesa, bank transfer or in kind</a>, or check our <a href="/careers/">careers</a> page for openings.', 'smile-community' ),
			)
		);
	}
	return $map;
}

/**
 * Introduction HTML for a category term, or '' when the term has its own
 * description or no introduction exists.
 *
 * @param WP_Term|int|null $term Term (defaults to the queried category).
 * @return string
 */
function smile_category_intro( $term = null ) {
	if ( null === $term ) {
		$term = get_queried_object();
	} elseif ( is_numeric( $term ) ) {
		$term = get_term( (int) $term, 'category' );
	}
	if ( ! $term instanceof WP_Term || 'category' !== $term->taxonomy ) {
		return '';
	}
	if ( '' !== trim( wp_strip_all_tags( (string) $term->description ) ) ) {
		return '';
	}
	$map = smile_category_intros();
	if ( empty( $map[ $term->slug ] ) ) {
		return '';
	}
	$html = (string) $map[ $term->slug ];
	if ( function_exists( 'smile_demo_fix_links' ) ) {
		$fixed = smile_demo_fix_links( array( 'x' => $html ) );
		$html  = is_array( $fixed ) && isset( $fixed['x'] ) ? (string) $fixed['x'] : $html;
	}
	return $html;
}

/**
 * Plain-text summary of an introduction for the meta description: the first
 * sentence(s), clipped to 155 characters.
 *
 * @param WP_Term|int|null $term Term.
 * @return string
 */
function smile_category_intro_summary( $term = null ) {
	$html = smile_category_intro( $term );
	if ( '' === $html ) {
		return '';
	}
	$text  = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $html ) ) );
	$parts = preg_split( '/(?<=[.!?])\s+/', $text );
	$out   = '';
	foreach ( (array) $parts as $sentence ) {
		$try = '' === $out ? $sentence : $out . ' ' . $sentence;
		if ( mb_strlen( $try ) > 155 ) {
			break;
		}
		$out = $try;
	}
	if ( '' === $out ) {
		$out = function_exists( 'smile_seo_clip' ) ? smile_seo_clip( $text, 155 ) : mb_substr( $text, 0, 155 );
	}
	return $out;
}

/**
 * Print the introduction on the category archive when the term has no
 * description of its own.
 *
 * @param string $description Archive description.
 * @return string
 */
function smile_category_archive_description( $description ) {
	if ( ! is_category() || '' !== trim( wp_strip_all_tags( (string) $description ) ) ) {
		return $description;
	}
	$intro = smile_category_intro();
	return '' === $intro ? $description : wpautop( $intro );
}
add_filter( 'get_the_archive_description', 'smile_category_archive_description' );
