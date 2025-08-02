<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Mediscut</title>
    <!-- Use Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header with Top Bar (Copied from index.html) -->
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
                <a href="appointment.php"><button class="w-full mt-2 bg-blue-600 text-white font-semibold py-2 px-6 rounded-full hover:bg-blue-700 transition-colors duration-200">Get Appointment</a></button>
            </div>
        </nav>
    </header>

    <main>
        <!-- Hero Section for About Page -->
        <section class="bg-blue-600 text-white py-20 px-6 lg:px-24 text-center">
            <h1 class="text-5xl font-bold mb-2">About Us</h1>
            <p class="text-xl text-blue-100">Your Health, Our Priority</p>
        </section>

        <!-- About Content Section -->
        <section class="py-20 px-6 lg:px-24">
            <div class="container mx-auto flex flex-col lg:flex-row items-center space-y-12 lg:space-y-0 lg:space-x-12">
                <div class="w-full lg:w-1/2">
                    <img src="https://media.istockphoto.com/id/2215185287/photo/nurse-woman-or-arms-crossed-with-stethoscope-at-hospital-for-healthcare-service-about-us-or.jpg?s=612x612&w=0&k=20&c=a5fPV-BmXdW99o8F99v7nc4KhDvftswG-yu7azTiSME=" alt="Doctors collaborating" class="rounded-xl shadow-lg w-full">
                </div>
                <div class="w-full lg:w-1/2">
                    <h2 class="text-4xl font-bold text-gray-800 mb-4">We Are A Professional And Friendly Care Provider.</h2>
                    <p class="text-gray-600 mb-6">
                        Mediscut is a leading provider of comprehensive healthcare services, dedicated to the well-being of our community. 
                        With a team of experienced and compassionate medical professionals, we strive to deliver personalized and high-quality care.
                    </p>
                    <ul class="space-y-4">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-blue-600 text-2xl mr-4"></i>
                            <span class="text-gray-700 text-lg">Quality and safety of patient care.</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-blue-600 text-2xl mr-4"></i>
                            <span class="text-gray-700 text-lg">Compassionate and personalized services.</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-blue-600 text-2xl mr-4"></i>
                            <span class="text-gray-700 text-lg">A full range of medical specialists.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        
        <!-- Team Section -->
        <section class="py-20 px-6 lg:px-24 bg-gray-50">
            <div class="container mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-800 mb-2">Our Professional Team</h2>
                    <p class="text-gray-500 max-w-xl mx-auto">
                        Meet the dedicated doctors who are committed to providing the best care possible.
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
                        <img src="https://img.freepik.com/premium-photo/covid-19-coronavirus-outbreak-healthcare-workers-pandemic-concept_1258-19738.jpg" alt="Doctor Khablan Jerry" class="w-full h-48 object-cover rounded-xl mb-4" alt="Doctor Khablan Jerry" class="w-full h-48 object-cover rounded-xl mb-4">
                        <div class="text-center">
                            <h3 class="text-xl font-semibold text-gray-800">Khablan Jerry</h3>
                            <p class="text-gray-500">Gynecology</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer (Copied from index.html) -->
    <footer class="bg-gray-800 text-white py-16 px-6 lg:px-24">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Footer Section 1 -->
            <div>
                <div class="flex items-center mb-4">
                    <img style="width: 70px; height: 70px" src="https://static.vecteezy.com/system/resources/previews/015/393/864/non_2x/green-healthcare-logo-design-with-human-life-symbol-illustration-concept-vector.jpg" alt="Mediscut Logo" class="mr-2 rounded-full">
                    <span class="text-xl font-bold">Serge MediscutCare</span>
                </div>
                <p class="text-gray-400 text-sm mb-4">
                   “Pain and effort are often part of the journey toward achieving something valuable.
                    Through hard work and perseverance, great results can be achieved, making the struggle worthwhile.”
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
                    "It is a long-established fact that people will experience pain in the pursuit of pleasure, 
                    but no one should be blamed unless they choose to pursue pleasure without responsibility."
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
