<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mediscut - Medical and Health</title>
    <!-- Use Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        /* Custom styles can be added here if needed */
        .hero-bg {
            background-image: url('http://googleusercontent.com/file_content/0');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .department-card.active {
            border-color: #2563EB;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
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
<?php
session_start();
?>

<?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
    <a href="appointment.php">
        <button class="hidden md:block bg-blue-600 text-white font-semibold py-2 px-6 rounded-full hover:bg-blue-700 transition-colors duration-200">
            Get Appointment
        </button>
    </a>
<?php else: ?>
    <a href="login.php">
        <button class="hidden md:block bg-gray-400 text-white font-semibold py-2 px-6 rounded-full cursor-not-allowed" title="Please log in first">
            Login to Book
        </button>
    </a>
<?php endif; ?>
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
        <!-- Hero Section -->
        <section class="hero-bg h-screen text-white flex items-center justify-start px-6 lg:px-24">
            <div class="container mx-auto max-w-2xl bg-blue-600 bg-opacity-70 rounded-xl p-8 backdrop-blur-sm">
                <h3 class="text-lg font-medium text-blue-100 mb-2">Medical And Health</h3>
                <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-4">A professional and friendly care provider.</h1>
                <p class="text-base text-blue-100 mb-6">
                    A professional and friendly care provider delivers expert treatment with compassion and respect. 
                    Their warm approach helps patients feel comfortable, supported, and valued.
                </p>
                <a href="about.php" target="_blank" rel="noopener noreferrer"><button class="bg-white text-blue-600 font-semibold py-3 px-8 rounded-full hover:bg-gray-200 transition-colors duration-200">
                    All Doctors
                    <i class="fas fa-arrow-right ml-2"></i>
                </a></button>
            </div>
        </section>

        <!-- Our All Department Section -->
        <section class="py-20 px-6 lg:px-24">
            <div class="container mx-auto text-center">
                <h2 class="text-4xl font-bold text-gray-800 mb-2">Our All Department</h2>
                <p class="text-gray-500 mb-12 max-w-xl mx-auto">
                    Discover the wide range of specialized departments we offer, each dedicated to providing expert care, 
                    advanced treatments, and compassionate service to meet your unique healthcare needs.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Department Card 1 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                             <i class="fas fa-heartbeat text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Cardiology</h3>
                    </div>
                    <!-- Department Card 2 -->
                    <div class="department-card active p-6 border-2 border-blue-600 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-600 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                            <i class="fas fa-eye text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-blue-600">Ophthalmology</h3>
                    </div>
                    <!-- Department Card 3 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                            <i class="fas fa-baby text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Gynecology</h3>
                    </div>
                    <!-- Department Card 4 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                            <i class="fas fa-tooth text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Dental Care</h3>
                    </div>
                    <!-- Department Card 5 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                             <i class="fas fa-paint-roller text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Plastic Surgery</h3>
                    </div>
                    <!-- Department Card 6 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                             <i class="fas fa-child text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Pediatrics</h3>
                    </div>
                    <!-- Department Card 7 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                             <i class="fas fa-stomach text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Gastrology</h3>
                    </div>
                    <!-- Department Card 8 -->
                    <div class="department-card p-6 border-2 border-gray-200 rounded-xl transition-all duration-300 transform hover:scale-105 hover:border-blue-600 cursor-pointer">
                        <div class="bg-blue-100 w-16 h-16 rounded-full mx-auto flex items-center justify-center mb-4">
                             <i class="fas fa-brain text-3xl text-blue-600"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Neurology</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- Professional Care Provider Section -->
        <section class="py-20 px-6 lg:px-24 bg-white">
            <div class="container mx-auto flex flex-col lg:flex-row items-center space-y-12 lg:space-y-0 lg:space-x-12">
                <div class="w-full lg:w-1/2 relative bg-blue-600 rounded-xl p-8 text-white flex flex-col justify-center">
                    <h3 class="text-lg font-medium text-blue-100 mb-2">Manage your health care</h3>
                    <h2 class="text-3xl lg:text-4xl font-bold leading-tight mb-4">Trust us to be there to help all and make things feel again.</h2>
                    <button class="w-fit bg-white text-blue-600 font-semibold py-3 px-8 rounded-full hover:bg-gray-200 transition-colors duration-200">
                        All Doctors
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                    <div class="absolute bottom-4 right-4 bg-white text-blue-600 w-16 h-16 rounded-full flex items-center justify-center cursor-pointer transform transition-transform duration-200 hover:scale-110">
                        <i class="fas fa-play text-xl"></i>
                    </div>
                </div>
                <div class="w-full lg:w-1/2">
                    <img src="https://media.istockphoto.com/id/638647058/photo/we-offer-our-patients-premium-healthcare-here.jpg?s=612x612&w=0&k=20&c=pek5ehwgsZNPemeEh4bObQ1U5DRPEs0WHleosG-daa8=" alt="Doctors collaborating" class="rounded-xl shadow-lg w-full">
                </div>
            </div>
        </section>

        <!-- Doctors Section -->
        <section class="py-20 px-6 lg:px-24 bg-gray-50">
            <div class="container mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">Professional Care Provider</h2>
                    <p class="text-gray-500 max-w-xl mx-auto">
                        "Pain itself in the pleasure is to be reproached, in order that the pleasure may avoid the pain. This pain does not result in any consequence."
                    </p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Doctor Card 1 -->
                    <div class="doctor-card bg-white p-4 rounded-xl shadow-lg transition-all duration-300 cursor-pointer">
                        <img src="https://t4.ftcdn.net/jpg/03/21/23/37/360_F_321233723_3nSdORPnL4nPOfGEocyCGVCI0RoXuRVo.jpg" alt="Doctor Chriss Taylor" class="w-full h-48 object-cover rounded-xl mb-4">
                        <div class="text-center">
                            <h3 class="text-xl font-semibold text-gray-800">Chriss Taylor</h3>
                            <p class="text-gray-500">Internal Medicine</p>
                        </div>
                    </div>
                    <!-- Doctor Card 2 -->
                    <div class="doctor-card bg-white p-4 rounded-xl shadow-lg transition-all duration-300 cursor-pointer">
                        <img src="https://pngimg.com/d/doctor_PNG16030.png" alt="Doctor Jonshon Aliveg" class="w-full h-48 object-cover rounded-xl mb-4">
                        <div class="text-center">
                            <h3 class="text-xl font-semibold text-gray-800">Jonshon Aliveg</h3>
                            <p class="text-gray-500">Plastic Surgery</p>
                        </div>
                    </div>
                    <!-- Doctor Card 3 -->
                    <div class="doctor-card bg-white p-4 rounded-xl shadow-lg transition-all duration-300 cursor-pointer">
                        <img src="https://media.istockphoto.com/id/1346711310/photo/portrait-of-smiling-female-doctor-wearing-uniform-standing.jpg?s=612x612&w=0&k=20&c=nPsBL7HwQ7y14HP6J7lcCyKl51X5pPSPGnweXHFzT9o=" alt="Doctor Triklan Munaska" class="w-full h-48 object-cover rounded-xl mb-4">
                        <div class="text-center">
                            <h3 class="text-xl font-semibold text-gray-800">Triklan Munaska</h3>
                            <p class="text-gray-500">Pediatrics</p>
                        </div>
                    </div>
                    <!-- Doctor Card 4 -->
                    <div class="doctor-card bg-white p-4 rounded-xl shadow-lg transition-all duration-300 cursor-pointer">
                        <img src="https://img.freepik.com/premium-photo/covid-19-coronavirus-outbreak-healthcare-workers-pandemic-concept_1258-19738.jpg" alt="Doctor Khablan Jerry" class="w-full h-48 object-cover rounded-xl mb-4">
                        <div class="text-center">
                            <h3 class="text-xl font-semibold text-gray-800">Khablan Jerry</h3>
                            <p class="text-gray-500">Gynecology</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="py-20 px-6 lg:px-24 bg-white">
            <div class="container mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">Patient Testimonials</h2>
                    <p class="text-gray-500 max-w-xl mx-auto">
                        We’re honored to share the voices of our patients. Their stories reflect the care, compassion, and trust that define every visit to our clinic.
                    </p>
                </div>
                <div class="flex items-center justify-center space-x-4">
                    <button class="text-gray-400 hover:text-blue-600 text-3xl"><i class="fas fa-chevron-left"></i></button>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Testimonial Card 1 -->
                        <div class="bg-gray-100 p-6 rounded-xl shadow-md">
                            <div class="flex items-center mb-4">
                                <img src="https://t3.ftcdn.net/jpg/02/99/04/20/360_F_299042079_vGBD7wIlSeNl7vOevWHiL93G4koMM967.jpg" alt="Amber Morales" class="rounded-full w-16 h-16 mr-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800">Urban Mugure</h4>
                                    <p class="text-sm text-gray-500">Product Designer</p>
                                    <div class="flex text-yellow-400 text-xs mt-1">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-600 italic">
                                From the moment I walked in, I felt at ease. The staff were incredibly professional and caring throughout my treatment. 
                                I can’t thank them enough for giving me my health back."
                            </p>
                        </div>
                        <!-- Testimonial Card 2 -->
                        <div class="hidden lg:block bg-gray-100 p-6 rounded-xl shadow-md">
                            <div class="flex items-center mb-4">
                                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTefdAYZ6uy2rn4ODl9zSL1KwCAhiEPo9Xm-g&s" alt="Amber Morales" class="rounded-full w-16 h-16 mr-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800">Tesh Michaella Mutesi</h4>
                                    <p class="text-sm text-gray-500">Product Designer</p>
                                    <div class="flex text-yellow-400 text-xs mt-1">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-600 italic">
                               "For years, I lived with back pain. But after working with the team here, I finally found relief. 
                               They listened, understood, and tailored a plan just for me. 
                               I feel like I have my life again."
                            </p>
                        </div>
                        <!-- Testimonial Card 3 -->
                        <div class="hidden lg:block bg-gray-100 p-6 rounded-xl shadow-md">
                            <div class="flex items-center mb-4">
                                <img src="https://www.shutterstock.com/image-photo/handsome-happy-african-american-bearded-600nw-2460702995.jpg" alt="Amber Morales" class="rounded-full w-16 h-16 mr-4">
                                <div>
                                    <h4 class="font-semibold text-gray-800">Muganwa Chriss</h4>
                                    <p class="text-sm text-gray-500">Product Designer</p>
                                    <div class="flex text-yellow-400 text-xs mt-1">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-600 italic">
                                "I was nervous about dental work, but the experience was surprisingly comfortable. 
                                Everything was explained clearly, and I was treated with respect every step of the way."
                            </p>
                        </div>
                    </div>
                    <button class="text-gray-400 hover:text-blue-600 text-3xl"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>

        <!-- Newsletter & Latest Posts Section -->
        <section class="py-20 px-6 lg:px-24 bg-gray-50">
            <div class="container mx-auto">
                <div class="bg-blue-600 text-white rounded-xl p-8 flex flex-col lg:flex-row justify-between items-center space-y-4 lg:space-y-0">
                    <h2 class="text-2xl font-bold">Get Every Single Updates Here.</h2>
                    <form action="server.php" method="POST" class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-2 w-full lg:w-auto">
                        <input type="email" name="email" placeholder="Enter Your Mail" class="py-3 px-6 rounded-full text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-300 w-full sm:w-auto">
                        <button type="submit" class="bg-yellow-400 text-blue-800 font-semibold py-3 px-8 rounded-full hover:bg-yellow-500 transition-colors duration-200">
                            Submit
                        </button>
                    </form>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-16 px-6 lg:px-24">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Footer Section 1 -->
            <div>
                <div class="flex items-center mb-4">
                    <img src="https://storage.googleapis.com/wr_blog/1/2021/07/WR_Blog_Img2_27-July-2021-1024x536.jpg" alt="Mediscut Logo" class="mr-2 rounded-full">
                </div>
            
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
                    Medical care is rapidly evolving thanks to technology. 
                    Innovations like telemedicine allow patients to consult doctors remotely, making healthcare more accessible.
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
