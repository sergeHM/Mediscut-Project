<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog - Mediscut</title>
    <!-- Use Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        .blog-card:hover .blog-image {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header with Top Bar -->
     <header>
        <div class="bg-blue-600 text-white text-xs py-2 px-6 lg:px-24">
            <div class="container mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <p class="hidden sm:block"><i class="fas fa-map-marker-alt mr-2"></i>kk 362 st Kigali, Kicukiro Niboye</p>
                    <p class="hidden sm:block"><i class="fas fa-envelope mr-2"></i>CustomerCare@SergeMediscutCare.com</p>
                </div>
                <div class="flex items-center space-x-4">
                    <p class="hidden sm:block"><i class="fas fa-phone-alt mr-2"></i>+250798654649</p>
                    <a href="login.php" class="text-white hover:text-blue-200">Login</a>
                    <span class="text-blue-200">|</span>
                    <a href="register.php" class="text-white hover:text-blue-200">Register</a>
                </div>
            </div>
        </div>

        <nav class="bg-white shadow-md">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <div class="flex items-center">
                    <img style="width: 100px; height: 100px" src="https://static.vecteezy.com/system/resources/previews/015/393/864/non_2x/green-healthcare-logo-design-with-human-life-symbol-illustration-concept-vector.jpg" alt="Mediscut Logo" class="mr-2 rounded-full">
                    <span class="text-2xl font-bold text-blue-600">Serge MediscutCare</span>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="index.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors duration-200">Home</a>
                    <a href="about.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors duration-200">About</a>
                    <a href="department.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors duration-200">Department</a>
                    <a href="pages.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors duration-200">Pages</a>
                    <a href="blog.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors duration-200">Blog</a>
                    <a href="contact.php" class="text-gray-600 hover:text-blue-600 font-medium transition-colors duration-200">Contact</a>
                </div>
                <a href="appointment.php"><button class="hidden md:block bg-blue-600 text-white font-semibold py-2 px-6 rounded-full hover:bg-blue-700 transition-colors duration-200">Get Appointment</a></button>
                <div class="md:hidden flex items-center">
                    <button id="menu-button" class="text-gray-600 hover:text-blue-600 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg py-4">
                <a href="index.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Home</a>
                <a href="about.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">About</a>
                <a href="department.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Department</a>
                <a href="pages.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Pages</a>
                <a href="blog.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Blog</a>
                <a href="contact.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Contact</a>
                <a href="login.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Login</a>
                <a href="register.php" class="block px-6 py-2 text-gray-600 hover:bg-gray-100">Register</a>
                <button class="w-full mt-2 bg-blue-600 text-white font-semibold py-2 px-6 rounded-full hover:bg-blue-700 transition-colors duration-200">Get Appointment</button>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section for Blog Page -->
        <section class="bg-blue-600 text-white py-20 px-6 lg:px-24 text-center">
            <h1 class="text-5xl font-bold mb-2">Our Blog</h1>
            <p class="text-xl text-blue-100">Latest news and health tips</p>
        </section>

        <!-- Blog Posts Section -->
        <section class="py-20 px-6 lg:px-24">
            <div class="container mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Blog Post Card 1 -->
                <div class="blog-card bg-white rounded-xl shadow-lg overflow-hidden transition-shadow duration-300 hover:shadow-xl">
                    <div class="overflow-hidden">
                        <img src="https://media.istockphoto.com/id/1295544143/photo/positive-male-doctor-is-making-telemedicine-online-video-call-with-his-patient.jpg?s=612x612&w=0&k=20&c=R_m1ZyriWqzLckphYRtn4affSoq16ehzMtb8qM6nvTM=" alt="Blog post image" class="blog-image w-full h-48 object-cover transition-transform duration-300">
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-500 mb-2">By Admin | March 15, 2024</p>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">A simple guide to healthy living and well-being.</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            Healthy living starts with small, consistent habits. Eat a balanced diet, stay active, get enough sleep, and manage stress. 
                            Drinking water, avoiding harmful substances, and staying connected with loved ones also boost well-being. 
                            A healthy lifestyle doesn't have to be complicated—it just takes daily care.
                        </p>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Read More <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
                <!-- Blog Post Card 2 -->
                <div class="blog-card bg-white rounded-xl shadow-lg overflow-hidden transition-shadow duration-300 hover:shadow-xl">
                    <div class="overflow-hidden">
                        <img src="https://media.istockphoto.com/id/918196500/photo/happy-male-doctor-discussing-with-patient-at-table-in-clinic.jpg?s=612x612&w=0&k=20&c=YGjXC3lpBxMVKXMt7ORbAynr7lvuem1Ylyijs8qh9Jc=" alt="Blog post image" class="blog-image w-full h-48 object-cover transition-transform duration-300">
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-500 mb-2">By Admin | March 10, 2025</p>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">The importance of regular check-ups with your doctor.</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            Regular check-ups help detect health issues early, even before symptoms appear. 
                            They allow doctors to monitor your overall well-being, update vaccinations, and offer advice on healthy living. 
                            Early detection often leads to easier and more effective treatment, keeping you healthier in the long run.
                        </p>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Read More <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
                <!-- Blog Post Card 3 -->
                <div class="blog-card bg-white rounded-xl shadow-lg overflow-hidden transition-shadow duration-300 hover:shadow-xl">
                    <div class="overflow-hidden">
                        <img src="https://images.pond5.com/medical-condition-animated-word-cloud-footage-077940433_iconl.jpeg" alt="Blog post image" class="blog-image w-full h-48 object-cover transition-transform duration-300">
                    </div>
                    <div class="p-6">
                        <p class="text-sm text-gray-500 mb-2">By Admin | March 05, 2024</p>
                        <h3 class="text-xl font-semibold text-gray-800 mb-4">Understanding common medical conditions.</h3>
                        <p class="text-gray-600 text-sm mb-4">
                            Understanding common medical conditions helps people recognize symptoms early and seek timely treatment. 
                            Conditions like diabetes, high blood pressure, and asthma affect millions and can often be managed with proper care, medication, and lifestyle changes. 
                            Awareness is the first step to better health.
                        </p>
                        <a href="#" class="text-blue-600 font-semibold hover:underline">Read More <i class="fas fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-16 px-6 lg:px-24">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Footer Section 1 -->
            <div>
                <div class="flex items-center mb-4">
                    <img style="width: 70px; height: 70px" src="https://static.vecteezy.com/system/resources/previews/015/393/864/non_2x/green-healthcare-logo-design-with-human-life-symbol-illustration-concept-vector.jpg" alt="Mediscut Logo" class="mr-2 rounded-full">
                    <span class="text-xl font-bold">Serge MediscutCare</span>
                </div>
                <p class="text-gray-400 text-sm mb-4">
                    Medical care is rapidly evolving thanks to technology. 
                    Innovations like telemedicine allow patients to consult doctors remotely, making healthcare more accessible.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center hover:bg-blue-700 transition-colors duration-200"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center hover:bg-blue-700 transition-colors duration-200"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center hover:bg-blue-700 transition-colors duration-200"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <!-- Footer Section 2: Departments -->
            <div>
                <h4 class="text-xl font-semibold mb-4">Departments</h4>
                <ul class="text-gray-400 space-y-2 text-sm">
                    <li><a href="#" class="hover:text-blue-400">Family Medicine</a></li>
                    <li><a href="#" class="hover:text-blue-400">Women's Health</a></li>
                    <li><a href="#" class="hover:text-blue-400">Pediatrics</a></li>
                    <li><a href="#" class="hover:text-blue-400">Cardiology</a></li>
                </ul>
            </div>
            <!-- Footer Section 3: Quick Links -->
            <div>
                <h4 class="text-xl font-semibold mb-4">Quick Links</h4>
                <ul class="text-gray-400 space-y-2 text-sm">
                    <li><a href="#" class="hover:text-blue-400">Our Doctors</a></li>
                    <li><a href="#" class="hover:text-blue-400">Department</a></li>
                    <li><a href="#" class="hover:text-blue-400">Blog Post</a></li>
                    <li><a href="#" class="hover:text-blue-400">Shop Product</a></li>
                </ul>
            </div>
            <!-- Footer Section 4: Blog Post -->
            <div>
                <h4 class="text-xl font-semibold mb-4">Blog Post</h4>
                <p class="text-gray-400 text-sm mb-2">
                    “Pain and effort are often part of the journey toward achieving something valuable.
                    Through hard work and perseverance, great results can be achieved, making the struggle worthwhile.”
                </p>
                <a href="#" class="text-blue-400 hover:underline">Read More</a>
            </div>
        </div>
        <div class="text-center text-gray-500 mt-12">
            <p>&copy; Copyright 2025. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // JavaScript for mobile menu toggle
        const menuButton = document.getElementById('menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        menuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
