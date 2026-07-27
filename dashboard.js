const mealsData = [
            {
                id: 1,
                name: "Plantain & Ndole",
                price: "FCFA 1,500",
                image: "Ndole.jpeg"
            },
            {
                id: 2,
                name: "Fried Rice with Chicken",
                price: "FCFA 2,800",
                image: "AI Jollof Rice.jpg"
            },
            {
                id: 3,
                name: "Garri & Egusi Soup",
                price: "FCFA 3,200",
                image: "Lunch is ready.jpg"
            },
            {
                id: 4,
                name: "Rice & Stew with Chicken",
                price: "FCFA 3,000",
                image: "Rice and Stew.jpg"
            },
            {
                id: 5,
                name: "Fufu & Eru",
                price: "FCFA 3,000",
                image: "Fufu and Eru.jpg"
            }
        ];

        
        document.addEventListener('DOMContentLoaded', function() {
            loadMeals();
            setupNavigation();
        });

       
        function loadMeals() {
            const mealsGrid = document.getElementById('mealsGrid');
            mealsGrid.innerHTML = '';

            mealsData.forEach(meal => {
                const mealCard = document.createElement('div');
                mealCard.className = 'meal-card';
                mealCard.innerHTML = `
                    <div class="meal-image">
                        <img src="${meal.image}" alt="${meal.name}">
                    </div>
                    <div class="meal-info">
                        <div class="meal-name">${meal.name}</div>
                        <div class="meal-footer">
                            <span class="meal-price">${meal.price}</span>
                            <button class="add-btn" onclick="addToCart(${meal.id})">Add</button>
                        </div>
                    </div>
                `;
                mealsGrid.appendChild(mealCard);
            });
        }

        // Navigation setup
        function setupNavigation() {
            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Prevent default only if not logout
                    if (!this.href.includes('logout')) {
                        e.preventDefault();
                    }
                    
                    // Remove active class from all links
                    navLinks.forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                });
            });
        }

        // Add to cart function
        function addToCart(mealId) {
            const meal = mealsData.find(m => m.id === mealId);
            if (meal) {
                alert(`${meal.name} added to cart!`);
                // TODO: Connect to backend API to add item to cart
                console.log('Added to cart:', meal);
            }
        }

        // View plans function
        function viewPlans() {
            alert('Redirecting to subscription plans...');
            // TODO: Navigate to subscription page
            window.location.href = '#subscription';
        }

        // Handle logout
        function handleLogout(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                alert('Logging out...');
                // TODO: Connect to backend API for logout
                window.location.href = 'login.php';
            }
        }