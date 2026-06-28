-- Seed membership plans
INSERT INTO membership_plans (name, description, price, duration_months, features) VALUES
('Starter Plan', 'Access to gym floor and standard locker rooms during off-peak hours.', 29.99, 1, 'Gym Floor Access,Standard Locker,1 Fitness Assessment,Free Wi-Fi'),
('Elite Monthly', 'Unlimited 24/7 gym access, free classes, and a personal coaching session.', 59.99, 1, '24/7 Access,All Group Classes,1 Personal Training Session,Premium Lockers,Towel Service'),
('VIP Annual Premium', 'Ultimate all-inclusive membership with custom dieting and monthly assessments.', 499.99, 12, '24/7 VIP Lounge Access,Unlimited Personal Training,Custom Workouts & Diets,Free Drinks & Smoothies,Sauna & Steam Room,Guest Passes Included');

-- Seed settings
INSERT INTO settings (key, value) VALUES
('gym_name', 'Apex Gym & Fitness'),
('gym_email', 'contact@apexgym.com'),
('gym_phone', '+1 (555) 123-4567'),
('gym_address', '101 Fitness Boulevard, Suite 500, Neon City'),
('currency', '$'),
('tax_rate', '8.25');

-- Seed gallery
INSERT INTO gallery (title, image_url, category) VALUES
('Cardio Zone', 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=600&auto=format&fit=crop', 'Cardio'),
('Powerlifting Racks', 'https://images.unsplash.com/photo-1517838277536-f5f99be501cd?q=80&w=600&auto=format&fit=crop', 'Strength'),
('Yoga & Pilates Studio', 'https://images.unsplash.com/photo-1518611012118-696072aa579a?q=80&w=600&auto=format&fit=crop', 'Yoga'),
('Pool & Sauna Spa', 'https://images.unsplash.com/photo-1579758629938-03607ccdbaba?q=80&w=600&auto=format&fit=crop', 'Facilities'),
('Crossfit Training Area', 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=600&auto=format&fit=crop', 'Strength'),
('Spin Class Studio', 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?q=80&w=600&auto=format&fit=crop', 'Cardio');

-- Seed blogs
INSERT INTO blogs (title, slug, content, image_url, status) VALUES
('5 Essential Rules of Bodybuilding Routines', '5-essential-rules-bodybuilding', 'Bodybuilding is more than just lifting weights. In this post, we explore progressive overload, diet intake, muscle recovery, rest cycles, and proper form execution.', 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?q=80&w=600&auto=format&fit=crop', 'published'),
('Perfecting Your Diet: Protein, Carbs, and Fats', 'perfecting-your-diet-macronutrients', 'Understanding macros is vital for anyone aiming to gain lean muscle or drop fat percentage. We break down standard daily intakes for active lifters.', 'https://images.unsplash.com/photo-1490645935967-10de6ba17061?q=80&w=600&auto=format&fit=crop', 'published'),
('Why Recovery Days Are Just as Critical as Training Days', 'importance-of-recovery-days', 'Muscle fibers repair and rebuild during recovery windows. Overtraining results in injury, joint deterioration, and metabolic burnout. Learn how to rest correctly.', 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?q=80&w=600&auto=format&fit=crop', 'published');

-- Seed Testimonials
INSERT INTO testimonials (name, role, content, rating, avatar, status) VALUES
('Marcus Aurelius', 'Powerlifter', 'Apex Gym completely transformed my strength. The professional squat racks and coaching staff are second to none. Best training spot in the city.', 5, 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop', 'approved'),
('Elena Rostova', 'Yoga Enthusiast', 'The group sessions and modern spa facilities offer the perfect post-workout recovery. High security and pristine cleaning make it feel premium.', 5, 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=200&auto=format&fit=crop', 'approved');
