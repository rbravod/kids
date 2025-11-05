<?php

function randomFrom($arr) {
    return $arr[array_rand($arr)];
}

$planetPrefixes = ["Vega", "Alpha", "Gamma", "Delta", "Rigel", "Zeta", "Tau", "Nova", "Kappa"];
$planetSuffixes = ["-Prime", "-IV", "-IX", "-Beta", "-Theta", "-Omega", "-Nebula"];

$planetTypes = [
    "Class M (habitable, mildly sarcastic atmosphere)",
    "Gas Giant (smells funny)",
    "Desert wasteland with excellent Wi-Fi",
    "Volcanic nightmare - perfect for team-building retreats",
    "Ocean world - bring floaties",
    "Frozen rock with a surprisingly aggressive penguin population"
];

$species = [
    "Silicon-based lifeform obsessed with bureaucracy",
    "Telepathic fungi with anxiety",
    "Energy beings who critique warp engines for fun",
    "Lizard philosophers who hate elevators",
    "Peaceful slimes with strong union representation",
    "Ancient AI that really wants compliments"
];

$techLevels = [
    "Stone age but emotionally mature",
    "Warp-capable and slightly smug about it",
    "Post-scarcity utopia (boring parties, though)",
    "Quantum tech but terrible user interfaces"
];

$threatLevels = [
    "Harmless unless provoked by bad pizza",
    "Mild - mostly cranky before morning coffee",
    "Significant (they have lasers and a podcast)",
    "Extreme - they invented bureaucratic torpedoes"
];

$scienceFacts = [
    "Rotates backwards every Tuesday due to cosmic indecision.",
    "Atmosphere contains 4% sarcasmonium.",
    "Tectonic plates synced to a jazz rhythm.",
    "Moon orbits sideways for dramatic effect.",
    "Magnetic field hums the TNG theme at 432Hz."
];

echo "🛰️ **Planetary Scan Report**\n";
echo "==============================\n";

echo "Planet Name: " . randomFrom($planetPrefixes) . randomFrom($planetSuffixes) . "\n";
echo "Planet Type: " . randomFrom($planetTypes) . "\n";
echo "Native Species: " . randomFrom($species) . "\n";
echo "Technology Level: " . randomFrom($techLevels) . "\n";
echo "Threat Level to Starfleet: " . randomFrom($threatLevels) . "\n";
echo "Scientific Observation: " . randomFrom($scienceFacts) . "\n\n";

echo "End of report. Recommend further study or immediate retreat.\n";
echo "Live long and avoid unnecessary away missions. 🖖\n";
