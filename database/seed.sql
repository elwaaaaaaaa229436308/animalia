-- Animalia Seed Data for MySQL
-- Run after schema.sql: mysql -u root -p animalia < database/seed.sql

USE animalia;

-- ============================================
-- SEED SPECIES
-- ============================================
INSERT INTO species (name, category, icon, description) VALUES
('Dog', 'pet', '🐕', 'Domestic dog - Canis lupus familiaris'),
('Cat', 'pet', '🐈', 'Domestic cat - Felis catus'),
('Horse', 'farm', '🐴', 'Domestic horse - Equus ferus caballus'),
('Cattle', 'farm', '🐄', 'Domestic cattle - Bos taurus'),
('Sheep', 'farm', '🐑', 'Domestic sheep - Ovis aries'),
('Goat', 'farm', '🐐', 'Domestic goat - Capra aegagrus hircus'),
('Pig', 'farm', '🐷', 'Domestic pig - Sus scrofa domesticus'),
('Chicken', 'bird', '🐔', 'Domestic chicken - Gallus gallus domesticus'),
('Duck', 'bird', '🦆', 'Domestic duck - Anas platyrhynchos domesticus'),
('Turkey', 'bird', '🦃', 'Domestic turkey - Meleagris gallopavo'),
('Rabbit', 'pet', '🐰', 'Domestic rabbit - Oryctolagus cuniculus'),
('Fish', 'aquatic', '🐟', 'Various aquarium and pond fish'),
('Parrot', 'bird', '🦜', 'Various parrot species'),
('Snake', 'reptile', '🐍', 'Various snake species'),
('Turtle', 'reptile', '🐢', 'Various turtle and tortoise species'),
('Hamster', 'pet', '🐹', 'Domestic hamster'),
('Guinea Pig', 'pet', '🐹', 'Domestic guinea pig - Cavia porcellus'),
('Llama', 'farm', '🦙', 'Domestic llama - Lama glama'),
('Alpaca', 'farm', '🦙', 'Domestic alpaca - Vicugna pacos'),
('Bee', 'farm', '🐝', 'Honey bee - Apis mellifera');

-- ============================================
-- SEED BREEDS
-- ============================================
-- Dog breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Dog'), 'Labrador Retriever', 'Friendly and outgoing sporting dog', 'Canada'),
((SELECT id FROM species WHERE name = 'Dog'), 'German Shepherd', 'Intelligent working dog', 'Germany'),
((SELECT id FROM species WHERE name = 'Dog'), 'Golden Retriever', 'Friendly, reliable, and devoted', 'Scotland'),
((SELECT id FROM species WHERE name = 'Dog'), 'Bulldog', 'Muscular and friendly companion', 'England'),
((SELECT id FROM species WHERE name = 'Dog'), 'Beagle', 'Merry and friendly hound', 'England'),
((SELECT id FROM species WHERE name = 'Dog'), 'Poodle', 'Intelligent and active water dog', 'Germany/France'),
((SELECT id FROM species WHERE name = 'Dog'), 'Rottweiler', 'Confident guardian and working dog', 'Germany'),
((SELECT id FROM species WHERE name = 'Dog'), 'Yorkshire Terrier', 'Feisty and affectionate toy breed', 'England');

-- Cat breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Cat'), 'Persian', 'Long-haired breed with round face', 'Iran'),
((SELECT id FROM species WHERE name = 'Cat'), 'Maine Coon', 'Large domesticated cat breed', 'United States'),
((SELECT id FROM species WHERE name = 'Cat'), 'Siamese', 'Distinctive pointed coloration', 'Thailand'),
((SELECT id FROM species WHERE name = 'Cat'), 'British Shorthair', 'Pedigreed British domestic cat', 'United Kingdom'),
((SELECT id FROM species WHERE name = 'Cat'), 'Ragdoll', 'Large, affectionate, semi-longhaired cat', 'United States');

-- Cattle breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Cattle'), 'Holstein', 'Known for high milk production', 'Netherlands/Germany'),
((SELECT id FROM species WHERE name = 'Cattle'), 'Angus', 'Black cattle used for beef', 'Scotland'),
((SELECT id FROM species WHERE name = 'Cattle'), 'Hereford', 'Beef cattle with white face', 'England'),
((SELECT id FROM species WHERE name = 'Cattle'), 'Jersey', 'Small dairy breed, rich milk', 'Jersey Island'),
((SELECT id FROM species WHERE name = 'Cattle'), 'Brahman', 'Heat-tolerant beef breed', 'India/USA');

-- Horse breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Horse'), 'Arabian', 'One of oldest breeds, endurance', 'Arabian Peninsula'),
((SELECT id FROM species WHERE name = 'Horse'), 'Thoroughbred', 'Racing and sport horse', 'England'),
((SELECT id FROM species WHERE name = 'Horse'), 'Quarter Horse', 'American breed for ranch work', 'United States'),
((SELECT id FROM species WHERE name = 'Horse'), 'Clydesdale', 'Scottish draft horse', 'Scotland'),
((SELECT id FROM species WHERE name = 'Horse'), 'Appaloosa', 'Spotted coat pattern breed', 'United States');

-- Sheep breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Sheep'), 'Merino', 'Fine wool producer', 'Spain'),
((SELECT id FROM species WHERE name = 'Sheep'), 'Suffolk', 'Meat breed with black face', 'England'),
((SELECT id FROM species WHERE name = 'Sheep'), 'Dorper', 'Hair sheep for meat', 'South Africa');

-- Goat breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Goat'), 'Boer', 'Meat goat breed', 'South Africa'),
((SELECT id FROM species WHERE name = 'Goat'), 'Nubian', 'Dairy breed with long ears', 'England/Africa'),
((SELECT id FROM species WHERE name = 'Goat'), 'Alpine', 'Hardy dairy breed', 'French Alps');

-- Chicken breeds
INSERT INTO breeds (species_id, name, description, origin) VALUES
((SELECT id FROM species WHERE name = 'Chicken'), 'Rhode Island Red', 'Dual-purpose breed', 'United States'),
((SELECT id FROM species WHERE name = 'Chicken'), 'Leghorn', 'Prolific white egg layer', 'Italy'),
((SELECT id FROM species WHERE name = 'Chicken'), 'Plymouth Rock', 'Friendly dual-purpose breed', 'United States'),
((SELECT id FROM species WHERE name = 'Chicken'), 'Brahma', 'Large feather-footed breed', 'United States');

-- ============================================
-- CREATE DEMO USER (password: demo123)
-- ============================================
INSERT INTO users (email, password, full_name, role, location, bio, is_verified) VALUES
('demo@animalia.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Demo User', 'owner', 'Texas, USA', 'Farm owner and animal lover managing a small mixed farm.', TRUE);

-- Get demo user ID for foreign keys
SET @demo_user_id = LAST_INSERT_ID();

-- ============================================
-- SEED DEMO FARM
-- ============================================
INSERT INTO farms (owner_id, name, description, farm_type, address, city, state, country, size_acres, established_date, is_verified) VALUES
(@demo_user_id, 'Green Valley Farm', 'A sustainable mixed farm raising cattle, chickens, and goats.', 'mixed', '1234 Farm Road', 'Austin', 'Texas', 'USA', 150.00, '2015-03-15', TRUE);

SET @demo_farm_id = LAST_INSERT_ID();

-- ============================================
-- SEED DEMO ANIMALS
-- ============================================
INSERT INTO animals (owner_id, farm_id, species_id, breed_id, name, tag_number, gender, date_of_birth, weight, status, description) VALUES
(@demo_user_id, @demo_farm_id, (SELECT id FROM species WHERE name = 'Cattle'), (SELECT id FROM breeds WHERE name = 'Angus'), 'Bessie', 'COW-001', 'female', '2020-04-12', 550.00, 'active', 'Healthy Angus cow, good milk producer'),
(@demo_user_id, @demo_farm_id, (SELECT id FROM species WHERE name = 'Cattle'), (SELECT id FROM breeds WHERE name = 'Hereford'), 'Duke', 'COW-002', 'male', '2019-08-22', 750.00, 'active', 'Strong Hereford bull'),
(@demo_user_id, @demo_farm_id, (SELECT id FROM species WHERE name = 'Chicken'), (SELECT id FROM breeds WHERE name = 'Rhode Island Red'), 'Ruby', 'CHK-001', 'female', '2023-01-15', 3.50, 'active', 'Excellent egg layer'),
(@demo_user_id, @demo_farm_id, (SELECT id FROM species WHERE name = 'Goat'), (SELECT id FROM breeds WHERE name = 'Nubian'), 'Billy', 'GOT-001', 'male', '2021-06-10', 75.00, 'active', 'Friendly Nubian buck'),
(@demo_user_id, NULL, (SELECT id FROM species WHERE name = 'Dog'), (SELECT id FROM breeds WHERE name = 'Labrador Retriever'), 'Max', 'DOG-001', 'male', '2022-03-20', 32.00, 'active', 'Farm dog, great with the animals');

-- ============================================
-- SEED DEMO ALERTS
-- ============================================
INSERT INTO smart_alerts (user_id, animal_id, alert_type, title, description, due_date, priority, is_active) VALUES
(@demo_user_id, (SELECT id FROM animals WHERE name = 'Bessie'), 'vaccination', 'Annual Vaccination Due', 'Bessie needs her annual vaccination booster', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'high', TRUE),
(@demo_user_id, (SELECT id FROM animals WHERE name = 'Max'), 'checkup', 'Vet Checkup', 'Schedule annual vet visit for Max', DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'medium', TRUE),
(@demo_user_id, (SELECT id FROM animals WHERE name = 'Ruby'), 'feeding', 'Switch Feed Type', 'Transition to layer feed for Ruby', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'low', TRUE);

-- ============================================
-- SEED DEMO HEALTH RECORDS
-- ============================================
INSERT INTO health_records (animal_id, record_type, title, description, vet_name, clinic_name, date_performed, cost) VALUES
((SELECT id FROM animals WHERE name = 'Bessie'), 'vaccination', 'Bovine Viral Diarrhea Vaccine', 'Annual BVD vaccination administered', 'Dr. Sarah Johnson', 'Austin Veterinary Clinic', DATE_SUB(CURDATE(), INTERVAL 350 DAY), 85.00),
((SELECT id FROM animals WHERE name = 'Max'), 'checkup', 'Annual Wellness Exam', 'Routine health check - all clear', 'Dr. Mike Peters', 'Paws & Claws Vet', DATE_SUB(CURDATE(), INTERVAL 180 DAY), 120.00),
((SELECT id FROM animals WHERE name = 'Duke'), 'treatment', 'Minor Wound Treatment', 'Treated small cut on front leg', 'Dr. Sarah Johnson', 'Austin Veterinary Clinic', DATE_SUB(CURDATE(), INTERVAL 30 DAY), 65.00);

-- ============================================
-- SEED DEMO MARKETPLACE LISTING
-- ============================================
INSERT INTO marketplace_listings (seller_id, listing_type, title, description, price, price_negotiable, location, city, state, country, status) VALUES
(@demo_user_id, 'equipment', 'Used Livestock Trailer', 'Well-maintained 16ft livestock trailer, fits 4 cattle or 8 goats. Minor wear.', 3500.00, TRUE, 'Austin Area', 'Austin', 'Texas', 'USA', 'active');

-- ============================================
-- SEED DEMO COMMUNITY POST
-- ============================================
INSERT INTO community_posts (author_id, content, post_type, likes_count) VALUES
(@demo_user_id, 'Just welcomed a new calf to Green Valley Farm! Mother and baby are both healthy. So grateful for another successful birth this season. #FarmLife #Cattle #NewBeginnings', 'showcase', 12);

SELECT 'Seed data inserted successfully!' AS message;
