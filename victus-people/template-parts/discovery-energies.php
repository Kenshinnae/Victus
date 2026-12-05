<?php
$energy_traits = array(
	'red'    => array( 'Fiery Red', array( 'Competitive', 'Demanding', 'Determined', 'Strong-willed', 'Purposeful' ) ),
	'blue'   => array( 'Cool Blue', array( 'Cautious', 'Precise', 'Deliberate', 'Questioning', 'Formal' ) ),
	'yellow' => array( 'Sunshine Yellow', array( 'Sociable', 'Dynamic', 'Demonstrative', 'Enthusiastic', 'Persuasive' ) ),
	'green'  => array( 'Earth Green', array( 'Caring', 'Encouraging', 'Sharing', 'Patient', 'Relaxed' ) ),
);
$energies = array();
foreach ( $energy_traits as $key => list( $name, $traits ) ) {
	$energies[] = array( 'energy' => $key, 'label' => $name, 'traits' => $traits, 'description' => implode( ', ', $traits ) );
}
get_template_part( 'template-parts/cases/wheel', null, array(
	'energies' => $energies,
	'caption'  => '',
	'label'    => $args['label'],
	'linked'   => $args['linked'],
	'show_tooltip' => false,
	'view_box' => '49 9 475 442',
) );
