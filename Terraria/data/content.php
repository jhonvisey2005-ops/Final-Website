<?php
// Beginner-friendly content storage. Edit these arrays to add or change entries.
$items = [
 ['name'=>'Copper Shortsword','type'=>'Weapon','description'=>'A basic starter sword for close-range combat.','detail'=>'A simple melee weapon that is useful during the first moments of a new world.'],
 ['name'=>'Healing Potion','type'=>'Consumable','description'=>'Restores health when used.','detail'=>'Keep healing potions ready before exploring caves or challenging bosses.'],
 ['name'=>'Wooden Bow','type'=>'Weapon','description'=>'A beginner-friendly ranged weapon.','detail'=>'Bows let players attack from a distance using different kinds of arrows.'],
 ['name'=>'Grappling Hook','wiki'=>'Grappling Hook','type'=>'Tool','description'=>'Helps players reach ledges and cross gaps.','detail'=>'Hooks are useful for movement, cave exploration and building.'],
 ['name'=>'Life Crystal','type'=>'Material','description'=>'A rare crystal that increases maximum life.','detail'=>'Life Crystals are found underground and permanently increase maximum health.'],
 ['name'=>'Magic Mirror','type'=>'Tool','description'=>'Returns the player to their spawn point.','detail'=>'A handy exploration item that can save a long trip back home.'],
];
$enchantments = [
 ['name'=>'Legendary','wiki'=>['Legendary (modifier)','Modifiers'],'type'=>'Melee modifier','description'=>'A powerful modifier for many melee weapons.','detail'=>'Modifiers change equipment statistics. The best modifier depends on the weapon and the player’s build.'],
 ['name'=>'Unreal','wiki'=>['Unreal (modifier)','Modifiers'],'type'=>'Ranged modifier','description'=>'A sought-after modifier for many ranged weapons.','detail'=>'Ranged weapon modifiers can improve combat statistics such as damage, speed and accuracy.'],
 ['name'=>'Mythical','wiki'=>['Mythical (modifier)','Modifiers'],'type'=>'Magic modifier','description'=>'A strong modifier for many magic weapons.','detail'=>'Magic weapon modifiers can affect damage, mana use, speed and knockback.'],
 ['name'=>'Warding','wiki'=>['Warding (modifier)','Modifiers'],'type'=>'Accessory modifier','description'=>'Improves defense on an accessory.','detail'=>'Accessory modifiers can support defensive or offensive play styles.'],
];
$biomes = [
 ['name'=>'Forest','type'=>'Surface biome','description'=>'A common starting area with trees, grass and gentle terrain.','detail'=>'The Forest is often where players begin building a base and meeting early NPCs.'],
 ['name'=>'Desert','type'=>'Surface biome','description'=>'A sandy region with unique creatures and underground tunnels.','detail'=>'Deserts contain sand, cacti, and their own underground areas and enemies.'],
 ['name'=>'Jungle','type'=>'Surface biome','description'=>'A lush and dangerous region filled with dense plants.','detail'=>'The Jungle contains valuable materials and challenging enemies.'],
 ['name'=>'Snow','type'=>'Surface biome','description'=>'A cold region with snow, ice and frozen caves.','detail'=>'The Snow biome has unique resources and underground ice formations.'],
 ['name'=>'Corruption','type'=>'Evil biome','description'=>'A spreading purple biome filled with dangerous creatures.','detail'=>'The Corruption is one of the two world evil variants.'],
 ['name'=>'Crimson','type'=>'Evil biome','description'=>'A red, unsettling biome with unusual enemies.','detail'=>'The Crimson is an alternative world evil to the Corruption.'],
 ['name'=>'Hallow','wiki'=>'The Hallow','type'=>'Hardmode biome','description'=>'A bright magical biome that appears after a major world change.','detail'=>'The Hallow features unique creatures, materials and colorful terrain.'],
 ['name'=>'Underworld','wiki'=>'The Underworld','type'=>'Deep biome','description'=>'A dangerous lava-filled region at the bottom of the world.','detail'=>'The Underworld is home to powerful enemies and important progression challenges.'],
];
$bosses = [
 ['name'=>'Eye of Cthulhu','type'=>'Pre-Hardmode','description'=>'A large flying eye and a common early boss challenge.','detail'=>'Players can summon it with a Suspicious Looking Eye at night, or it may appear under certain conditions.'],
 ['name'=>'Eater of Worlds','type'=>'Pre-Hardmode','description'=>'A massive segmented worm associated with the Corruption.','detail'=>'This boss is fought in worlds that contain the Corruption.'],
 ['name'=>'Skeletron','type'=>'Pre-Hardmode','description'=>'A skeletal guardian protecting the Dungeon.','detail'=>'Speak to the Old Man at the Dungeon entrance at night to challenge Skeletron.'],
 ['name'=>'Wall of Flesh','type'=>'Pre-Hardmode','description'=>'A major boss that triggers Hardmode when defeated.','detail'=>'Defeating the Wall of Flesh changes the world and unlocks a new stage of progression.'],
 ['name'=>'The Twins','type'=>'Hardmode','description'=>'A pair of mechanical eyes with different attacks.','detail'=>'The Twins are one of the mechanical bosses encountered in Hardmode.'],
 ['name'=>'Plantera','type'=>'Hardmode','description'=>'A powerful plant boss found in the Underground Jungle.','detail'=>'Plantera becomes available after the mechanical bosses have been defeated.'],
 ['name'=>'Moon Lord','type'=>'Final boss','description'=>'A powerful endgame boss and major final challenge.','detail'=>'Moon Lord is summoned after the Lunar Events or by using a Celestial Sigil.'],
];
$npcs = [
 ['name'=>'Guide','type'=>'Town NPC','description'=>'Offers crafting help and useful advice.','detail'=>'The Guide can show recipes when an item is placed in the crafting interface.'],
 ['name'=>'Merchant','type'=>'Town NPC','description'=>'Sells basic supplies and useful everyday items.','detail'=>'The Merchant can move in when the player meets the required housing and coin conditions.'],
 ['name'=>'Nurse','type'=>'Town NPC','description'=>'Can heal the player for a fee.','detail'=>'The Nurse provides a convenient way to restore health and remove certain debuffs.'],
 ['name'=>'Arms Dealer','type'=>'Town NPC','description'=>'Sells guns and ammunition.','detail'=>'The Arms Dealer can move in when the player has a qualifying firearm or bullets.'],
 ['name'=>'Dryad','type'=>'Town NPC','description'=>'Sells nature-themed items and reports world evil status.','detail'=>'The Dryad becomes available after a boss has been defeated and housing is ready.'],
 ['name'=>'Mechanic','type'=>'Town NPC','description'=>'Sells wiring tools and mechanisms.','detail'=>'The Mechanic is found in the Dungeon and can help players build traps and contraptions.'],
];
$crafting = [
 ['name'=>'Work Bench','type'=>'Crafting station','description'=>'A basic station for simple recipes.','detail'=>'One of the first crafting stations players usually make.'],
 ['name'=>'Furnace','type'=>'Crafting station','description'=>'Smelts ores into metal bars.','detail'=>'A furnace is essential for processing many ores and crafting materials.'],
 ['name'=>'Anvil','type'=>'Crafting station','description'=>'Used to craft many weapons, tools and armor pieces.','detail'=>'Anvils unlock a large group of equipment recipes.'],
 ['name'=>'Alchemy Table','type'=>'Crafting station','description'=>'Useful for crafting potions with a chance to save ingredients.','detail'=>'Found in the Dungeon and useful for potion crafting.'],
];
$facts = [
 'Terraria was first released for PC on May 16, 2011.',
 'The Guide can explain many crafting recipes when shown an ingredient.',
 'World generation creates different landscapes and cave systems for each world.',
 'The game includes both Corruption and Crimson as alternative evil biomes.',
 'Players can build homes, arenas, farms, castles and many other structures.',
 'Fishing can provide crates, quest rewards and useful items.',
];
?>