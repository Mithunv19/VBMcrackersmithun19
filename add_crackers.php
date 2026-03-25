<?php
require "includes/common.php";

$crackers = [
  ["code" => "c021", "name" => "Deluxe Pencil Sparklers", "mrp" => 250, "price" => 125, "image" => "images/crackerimg/0e42e5fc-015a-46a4-be41-0d79d436e835_large.jpg"],
  ["code" => "c022", "name" => "12cm Electric Sparklers", "mrp" => 200, "price" => 100, "image" => "images/crackerimg/12cm-electric-crackersshope.jpg"],
  ["code" => "c023", "name" => "3000 Wala Deluxe Garland", "mrp" => 3000, "price" => 1500, "image" => "images/crackerimg/3000-wala-cracker.jpg"],
  ["code" => "c024", "name" => "4 Parrot Bird Crackers", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/4-parrot-cracker-500x500.webp"],
  ["code" => "c025", "name" => "7 Shots Multi Color", "mrp" => 1000, "price" => 500, "image" => "images/crackerimg/7-Shots-1.jpg"],
  ["code" => "c026", "name" => "Agni Atom 666 Bomb", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/Agni-Atom-666-Bomb-Crackers.webp"],
  ["code" => "c027", "name" => "Chit Put Fun Crackers", "mrp" => 240, "price" => 120, "image" => "images/crackerimg/Chit-Put-min-scaled.jpg"],
  ["code" => "c028", "name" => "Classic Color Sparklers", "mrp" => 360, "price" => 180, "image" => "images/crackerimg/Classis-color-spackerls-scaled.jpg"],
  ["code" => "c029", "name" => "Ground Chakkar Big (25 Pcs)", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/Ground Chakkar Big 25Pcs.jpg.webp"],
  ["code" => "c030", "name" => "Ground Chakkar Deluxe", "mrp" => 400, "price" => 200, "image" => "images/crackerimg/Ground-Chakara-Big-1-scaled.jpg"],
  ["code" => "c031", "name" => "Iron Man Powerful Bomb", "mrp" => 700, "price" => 350, "image" => "images/crackerimg/Iron-Man-scaled.jpg"],
  ["code" => "c032", "name" => "Lotus Wheel Ground Chakkar", "mrp" => 900, "price" => 450, "image" => "images/crackerimg/Lotus-Wheel-Ground-Chakkar-scaled.jpg"],
  ["code" => "c033", "name" => "Special Flower Pot", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/S7B6241-scaled.jpg"],
  ["code" => "c034", "name" => "Sunlight Gift Box", "mrp" => 1600, "price" => 800, "image" => "images/crackerimg/SUNLIGHT.jpg"],
  ["code" => "c035", "name" => "Mega Family Pack", "mrp" => 2000, "price" => 1000, "image" => "images/crackerimg/Screenshot_20201105-092924__01.jpg"],
  ["code" => "c036", "name" => "Standard Gift Box", "mrp" => 1200, "price" => 600, "image" => "images/crackerimg/Screenshot_20201105-092929__01.jpg"],
  ["code" => "c037", "name" => "Premium Gift Assortment", "mrp" => 2500, "price" => 1250, "image" => "images/crackerimg/Screenshot_20201105-092936__01.jpg"],
  ["code" => "c038", "name" => "Kids Special Pack", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/Screenshot_20201105-092941__01.jpg"],
  ["code" => "c039", "name" => "Diwali Dhamaka Box", "mrp" => 1500, "price" => 750, "image" => "images/crackerimg/Screenshot_20201105-093225__01.jpg"],
  ["code" => "c040", "name" => "Super Hit Gift Box", "mrp" => 1800, "price" => 900, "image" => "images/crackerimg/Screenshot_20201105-093227__01.jpg"],
  ["code" => "c041", "name" => "Celebration Gift Box", "mrp" => 2200, "price" => 1100, "image" => "images/crackerimg/Screenshot_20201105-093233__01.jpg"],
  ["code" => "c042", "name" => "Magic Color Box", "mrp" => 1400, "price" => 700, "image" => "images/crackerimg/Screenshot_20201105-093349__01.jpg"],
  ["code" => "c043", "name" => "Sparkle Queen Box", "mrp" => 1000, "price" => 500, "image" => "images/crackerimg/Screenshot_20201105-093438__01.jpg"],
  ["code" => "c044", "name" => "Grand Finale Box", "mrp" => 3000, "price" => 1500, "image" => "images/crackerimg/Screenshot_20201105-093627__01.jpg"],
  ["code" => "c045", "name" => "Royal Gift Box", "mrp" => 2800, "price" => 1400, "image" => "images/crackerimg/Screenshot_20201105-093629__01.jpg"],
  ["code" => "c046", "name" => "500 Wala Garland", "mrp" => 400, "price" => 200, "image" => "images/crackerimg/Screenshot_20201105-094051__01.jpg"],
  ["code" => "c047", "name" => "100 Wala Garland", "mrp" => 240, "price" => 120, "image" => "images/crackerimg/Screenshot_20201105-094102__01.jpg"],
  ["code" => "c048", "name" => "24 Wala Garland", "mrp" => 200, "price" => 100, "image" => "images/crackerimg/Screenshot_20201105-094111__01.jpg"],
  ["code" => "c049", "name" => "50 Wala Garland", "mrp" => 250, "price" => 125, "image" => "images/crackerimg/Screenshot_20201105-094117__01.jpg"],
  ["code" => "c050", "name" => "75 Wala Garland", "mrp" => 300, "price" => 150, "image" => "images/crackerimg/Screenshot_20201105-094123__01.jpg"],
  ["code" => "c051", "name" => "Mini Bullet Bomb", "mrp" => 300, "price" => 150, "image" => "images/crackerimg/Screenshot_20201105-094208__01.jpg"],
  ["code" => "c052", "name" => "Hydrogen Bomb", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/Screenshot_20201105-094215__01.jpg"],
  ["code" => "c053", "name" => "Classic Bomb", "mrp" => 400, "price" => 200, "image" => "images/crackerimg/Screenshot_20201105-094234__01.jpg"],
  ["code" => "c054", "name" => "Mega Bomb Box", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/Screenshot_20201105-094239__01.jpg"],
  ["code" => "c055", "name" => "2000 Wala Special Garland", "mrp" => 1600, "price" => 800, "image" => "images/crackerimg/Screenshot_20201105-094306__01.jpg"],
  ["code" => "c056", "name" => "5000 Wala Special Garland", "mrp" => 3000, "price" => 1500, "image" => "images/crackerimg/Screenshot_20201105-094316__01.jpg"],
  ["code" => "c057", "name" => "10000 Wala Mega Garland", "mrp" => 5000, "price" => 2500, "image" => "images/crackerimg/Screenshot_20201105-094323__01.jpg"],
  ["code" => "c058", "name" => "1000 Wala Deluxe Garland", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/Screenshot_20201105-094327__01.jpg"],
  ["code" => "c059", "name" => "2000 Wala Garland Pro", "mrp" => 1800, "price" => 900, "image" => "images/crackerimg/Screenshot_20201105-094333__01.jpg"],
  ["code" => "c060", "name" => "5000 Wala Garland Elite", "mrp" => 4000, "price" => 2000, "image" => "images/crackerimg/Screenshot_20201105-094342__01.jpg"],
  ["code" => "c061", "name" => "Stripped Bijli Crackers", "mrp" => 200, "price" => 100, "image" => "images/crackerimg/Stripped-Bijli-scaled.webp"],
  ["code" => "c062", "name" => "Aerial Fantasy Assorted", "mrp" => 1200, "price" => 600, "image" => "images/crackerimg/aerial-fantasy-assorted.jpg"],
  ["code" => "c063", "name" => "Color Match Sticks", "mrp" => 200, "price" => 100, "image" => "images/crackerimg/color-matches-crackersshope.jpg"],
  ["code" => "c064", "name" => "Festival Delight Box", "mrp" => 1000, "price" => 500, "image" => "images/crackerimg/festival-crackers.jpg"],
  ["code" => "c065", "name" => "Ground Chakkar Regular", "mrp" => 300, "price" => 150, "image" => "images/crackerimg/ground-chakkar.jpg"],
  ["code" => "c066", "name" => "Double Sky Shot", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/images (1).jfif"],
  ["code" => "c067", "name" => "Giant Sky Shot", "mrp" => 1400, "price" => 700, "image" => "images/crackerimg/images (10).jfif"],
  ["code" => "c068", "name" => "Whistling Rocket", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/images (11).jfif"],
  ["code" => "c069", "name" => "Colorful Fountain", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/images (12).jfif"],
  ["code" => "c070", "name" => "Digital Sky Shot", "mrp" => 2000, "price" => 1000, "image" => "images/crackerimg/images (13).jfif"],
  ["code" => "c071", "name" => "Musical Cracker", "mrp" => 400, "price" => 200, "image" => "images/crackerimg/images (14).jfif"],
  ["code" => "c072", "name" => "Hydro Bomb Special", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/images (15).jfif"],
  ["code" => "c073", "name" => "Laxmi Bomb Elite", "mrp" => 300, "price" => 150, "image" => "images/crackerimg/images (16).jfif"],
  ["code" => "c074", "name" => "Golden Chariot Shot", "mrp" => 700, "price" => 350, "image" => "images/crackerimg/images (17).jfif"],
  ["code" => "c075", "name" => "Silver Screen Shot", "mrp" => 900, "price" => 450, "image" => "images/crackerimg/images (18).jfif"],
  ["code" => "c076", "name" => "Night Queen Shot", "mrp" => 1200, "price" => 600, "image" => "images/crackerimg/images (19).jfif"],
  ["code" => "c077", "name" => "Double Color Shot", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/images (2).jfif"],
  ["code" => "c078", "name" => "Ground Chakkar Giant", "mrp" => 1000, "price" => 500, "image" => "images/crackerimg/images (20).jfif"],
  ["code" => "c079", "name" => "Green Cracker Pack", "mrp" => 300, "price" => 150, "image" => "images/crackerimg/images (21).jfif"],
  ["code" => "c080", "name" => "Agni Bomb Special", "mrp" => 700, "price" => 350, "image" => "images/crackerimg/images (22).jfif"],
  ["code" => "c081", "name" => "Color Pencil Big", "mrp" => 250, "price" => 125, "image" => "images/crackerimg/images (23).jfif"],
  ["code" => "c082", "name" => "Peacock Fountain Special", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/images (24).jfif"],
  ["code" => "c083", "name" => "Mini Peacock Fountain", "mrp" => 400, "price" => 200, "image" => "images/crackerimg/images (25).jfif"],
  ["code" => "c084", "name" => "Silver Peacock Shot", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/images (26).jfif"],
  ["code" => "c085", "name" => "Dragon Spark Fountain", "mrp" => 1000, "price" => 500, "image" => "images/crackerimg/images (27).jfif"],
  ["code" => "c086", "name" => "Bada Peacock Shot", "mrp" => 1200, "price" => 600, "image" => "images/crackerimg/images (28).jfif"],
  ["code" => "c087", "name" => "Toy Cracker Gun", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/images (29).jfif"],
  ["code" => "c088", "name" => "Triple Dynamic Shot", "mrp" => 700, "price" => 350, "image" => "images/crackerimg/images (3).jfif"],
  ["code" => "c089", "name" => "Sun Drops Fountain", "mrp" => 700, "price" => 350, "image" => "images/crackerimg/images (30).jfif"],
  ["code" => "c090", "name" => "Magic Fountain Deluxe", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/images (31).jfif"],
  ["code" => "c091", "name" => "Twinkling Star Sparkler", "mrp" => 400, "price" => 200, "image" => "images/crackerimg/images (32).jfif"],
  ["code" => "c092", "name" => "Mega Sky Shot", "mrp" => 1200, "price" => 600, "image" => "images/crackerimg/images (4).jfif"],
  ["code" => "c093", "name" => "Super Multi Shot", "mrp" => 1500, "price" => 750, "image" => "images/crackerimg/images (5).jfif"],
  ["code" => "c094", "name" => "Fancy Rocket Pack", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/images (6).jfif"],
  ["code" => "c095", "name" => "Royal Flower Pot", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/images (7).jfif"],
  ["code" => "c096", "name" => "Ultimate Bomb Pack", "mrp" => 600, "price" => 300, "image" => "images/crackerimg/images (8).jfif"],
  ["code" => "c097", "name" => "Grand Aerial Shot", "mrp" => 1800, "price" => 900, "image" => "images/crackerimg/images (9).jfif"],
  ["code" => "c098", "name" => "Deluxe Cracker Mix", "mrp" => 1200, "price" => 600, "image" => "images/crackerimg/images.jfif"],
  ["code" => "c099", "name" => "Premium Cracker Assortment", "mrp" => 1500, "price" => 750, "image" => "images/crackerimg/images.png"],
  ["code" => "c100", "name" => "Lunik Rocket Express", "mrp" => 900, "price" => 450, "image" => "images/crackerimg/lunik-rocket-express.jpg"],
  ["code" => "c101", "name" => "Man Pasand 25 Shots", "mrp" => 3000, "price" => 1500, "image" => "images/crackerimg/man-pasand-25-shots-firecrackers.jpg"],
  ["code" => "c102", "name" => "Rang Night 30 Shots", "mrp" => 3600, "price" => 1800, "image" => "images/crackerimg/rang-night-30-shots-crackers.jpg"],
  ["code" => "c103", "name" => "Repeating Sky Shots", "mrp" => 2400, "price" => 1200, "image" => "images/crackerimg/repeating-shots.jpg"],
  ["code" => "c104", "name" => "Rocket Parachute Pack", "mrp" => 800, "price" => 400, "image" => "images/crackerimg/rockets.jpg"],
  ["code" => "c105", "name" => "Fancy Special Crackers", "mrp" => 500, "price" => 250, "image" => "images/crackerimg/ueiuw.jpeg"]
];

echo "Adding crackers...\n";
foreach ($crackers as $c) {
    $code = $c['code'];
    $name = mysqli_real_escape_string($con, $c['name']);
    $mrp = $c['mrp'];
    $price = $c['price'];
    $image = $c['image'];
    $status = 'In Stock';

    $sql = "INSERT INTO item (code, name, mrp, price, image, stock_status) VALUES ('$code', '$name', $mrp, $price, '$image', '$status')";
    if (mysqli_query($con, $sql)) {
        echo "✅ Added: $name\n";
    } else {
        echo "❌ Error adding $name: " . mysqli_error($con) . "\n";
    }
}
echo "Done!\n";
?>
