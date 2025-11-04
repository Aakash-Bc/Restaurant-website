<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Restaurant Website</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   

    <!-- custom css file link-->
    
    <link rel="stylesheet" href="style.css">

    
</head>
<body>
    <!-- Header section start-->
    <header>
        <a href="#" class="logo"> <i class="fas fa-utensils"></i>Restro. </a>
        <nav class="navbar">
            <a class="active" href="#Home">Home</a>
            <a href="#Dishes">Dishes</a>
            <a href="#About">About us</a>
            <a href="#Menu">Menu</a>
            <a href="#Reviews">Reviews</a> 
            <a href="#Order">Order</a>
        </nav>
    </header>
    <!-- Header section end-->

    <!-- Search form-->

    <a href="#login" class="btn">Login</a>

  

    <!-- home section starts-->
    <section class="home" id="Home">
        <div class="swiper mySwiper home-slider">
            <div class="swiper-wrapper wrapper">
              
                <div class="swiper-slide slide">
                    <div class="content">
                        <span> Our Special Dish</span>
                        <h3>Spicy Noodles</h3>
                        <p>"Spicy noodles: a flavor explosion"</p>
                        <a href="#Order" class="btn order-now-btn">Order now</a>
                    </div>
                    <div class="image">
                        <img src="images/spcy noodles.png" alt="">
                    </div>
                </div>
                <div class="swiper-slide slide">
                    <div class="content">
                        <span> Our Special Dish</span>
                        <h3>Spicy Volcano Pizza</h3>
                        <p>"Taste the heat in every bite of our Fiery Delight!"</p>
                        <a href="#Order" class="btn order-now-btn">Order now</a>
                    </div>
                    <div class="image">
                        <img src="images/hot pizza.png" alt="">
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>
    <!-- home section ends-->

<!--Dishes section starts-->
<section class="Dishes" id="Dishes">
    <h3 class="sub-heading">Our dishes</h3>
    <h1 class="heading">Popular dishes</h1>
    <div class="box-container">
        <div class="box">
            <img src="images/burger.png" alt="">
            <h3>Chicken Burger</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 250</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>

        <div class="box">
            <img src="images/french fry.png" alt="">
            <h3>French fry</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 150</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>

        <div class="box">
            <img src="images/fry rice.png" alt="">
            <h3>Fried rice</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 180</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>

        <div class="box">
            <img src="images/bryani.png" alt="">
            <h3>Bryani</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 300</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>

        <div class="box">
            <img src="images/coffee.png" alt="">
            <h3>Coffee</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 200</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>


        <div class="box">
            <img src="images/masu.png" alt="">
            <h3>Grilled chicken</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 350</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>

        <div class="box">
            <img src="images/buff-keema-noodles-removebg-preview.png" alt="">
            <h3>Keema noodles</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 200</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>

        <div class="box">
            <img src="images/Chicken pizza.png" alt="">
            <h3>Chicken pizza</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Rs 350</span>
            <a href="#Order" class="btn order-now-btn">Order now</a>
        </div>
    </div>
</section>

<!--Dishes section ends-->



<!--About us section start-->

<section class="About" id="About">
    <h3 class="sub-heading">About</h3>
    <h1 class="heading">Why choose us?</h1>

     <div class="row">
        <div class="image">
            <img src="images/360_F_565220597_DjMSnmmbovq13MB8b8ET8ydwP0iOKuMX.jpg" alt="">
        </div>
        <div class="content">
            <h3>Best food in the town</h3>
            <p>Welcome to Restro, where culinary artistry meets unforgettable flavors! Indulge in our exquisite dishes, crafted from the freshest ingredients and inspired by global cuisine. 
            Enjoy a warm, inviting ambiance perfect for any occasion.</p>
            <p> Join us for an unparalleled dining experience that will leave you coming back for more!</p> 


            <div class="icons-container">
                <div class="icons">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Free Deliverry</span>
                </div>
                <div class="icons">
                    <i class="fas fa-dollar-sign"></i>
                    <span>Easy Payments</span>
                </div>
                <div class="icons">
                    <i class="fas fa-headset"></i>
                    <span>24/7 Services</span>
                </div>

            </div>
            <a href="#" class="btn">Learn more..!</a>
        </div>
     </div>
</section>
<!--About us section end-->

<!--Menu section start-->
<section class="Menu" id="Menu">
    <h3 class="sub-heading">Our Menu</h3>
    <h1 class="heading">Today'speciality </h1>
    <div class="box-container">
        <div class="box">
            <div class="image">
                <img src="images/coffee.png" alt="">
            </div>
            <div class="content">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <h3>Coffee</h3>
                <p>Experience the finest coffee, brewed to perfection, every time!</p>
                <a href="#Order" class="btn order-now-btn">Order now</a>
                <span class="Price"> RS 280</span>
        </div>
    </div>

    <div class="box">
        <div class="image">
            <img src="images/chicken momo.png" alt="">
        </div>
        <div class="content">
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <h3>Chicken Momo</h3>
            <p>Discover the irresistible taste of our authentic, mouth-watering momos!</p>
            <a href="#Order" class="btn order-now-btn">Order now</a>
            <span class="Price"> RS 150</span>
    </div>
</div>

<div class="box">
    <div class="image">
        <img src="images/fry rice.png" alt="">
    </div>
    <div class="content">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Fried Rice</h3>
        <p>Irresistible fried rice: bursting flavors, fresh ingredients, culinary perfection!</p>
        <a href="#Order" class="btn order-now-btn">Order now</a>
        <span class="Price"> RS 180</span>
</div>
</div>

<div class="box">
    <div class="image">
        <img src="images/Fried-Buff-Momo.png" alt="">
    </div>
    <div class="content">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Buff Momo</h3>
        <p>"Deliciously crispy fry buff momo: A perfect blend of flavors!"</p>
        <a href="#Order" class="btn order-now-btn">Order now</a>
        <span class="Price"> RS 180</span>
</div>
</div>

<div class="box">
    <div class="image">
        <img src="images/masu.png" alt="">
    </div>
    <div class="content">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Grilled Chicken</h3>
        <p>"Succulent grilled chicken: Juicy, flavorful, and grilled to perfection daily."</p>
        <a href="#Order" class="btn order-now-btn">Order now</a>
        <span class="Price"> RS 350</span>
</div>
</div>

<div class="box">
    <div class="image">
        <img src="images/burger.png" alt="">
    </div>
    <div class="content">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Burger</h3>
        <p>"Juicy, flavorful burgers that redefine your dining experience. Taste perfection!"</p>
        <a href="#Order" class="btn order-now-btn">Order now</a>
        <span class="Price"> RS 250</span>
</div>
</div>

<div class="box">
    <div class="image">
        <img src="images/buff-keema-noodles-removebg-preview.png" alt="">
    </div>
    <div class="content">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Keema Noodles</h3>
        <p>"Savor our flavorful Keema Noodles: a fusion delight awaits you!"</p>
        <a href="#Order" class="btn order-now-btn">Order now</a>
        <span class="Price"> RS 200</span>
</div>
</div>

<div class="box">
    <div class="image">
        <img src="images/bryani.png" alt="">
    </div>
    <div class="content">
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <h3>Biryani</h3>
        <p>"Savor authentic biryani, rich in flavor and tradition today!"</p>
        <a href="#Order" class="btn order-now-btn">Order now</a>
        <span class="Price"> RS 300</span>
</div>
</div>
</div>
</section>
<!--Menu section end-->


<!--Review section start-->
<section class="Reviews" id="Reviews">
    <h3 class="sub-heading">Customer's reviews</h3>
    <h1 class="heading">What they said about us?</h1>
    <div class="swiper-container Review-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>
                <div class="user">
                    <img src="images/aakash.jpg" alt="">
                    <div class="user-info">
                        <h3>Aakash Bc</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
                <p>
                    "Delicious food, charming ambiance, excellent service—a culinary delight every visit!"</p>
            </div>
        </div>
    </div>
    <div class="swiper-container Review-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>
                <div class="user">
                    <img src="images/deinish bro.png" alt="">
                    <div class="user-info">
                        <h3> Denish Acharya</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
                <p>
                    "Good food, charming ambiance, excellent services"</p>
            </div>
        </div>
    </div>
    <div class="swiper-container Review-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>
                <div class="user">
                    <img src="images/anu.jpg" alt="">
                    <div class="user-info">
                        <h3>Anu Karki</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                    </div>
                </div>
                <p>
                    "Wow,very testy food.I love it."</p>
            </div>
        </div>
    </div>
</section>
<!--Review section end-->


<section class="Order" id="Order">
    <h3 class="sub-heading">Order now</h3>
    <h1 class="heading">Free and Fast</h1>
    <form action="order.php" method="post">
        <div class="inputBox">
            <div class="input">
                <span>Your Name</span>
                <input type="text" id="name" name="name" placeholder="Enter your name"    pattern="[A-Za-z\s]+" title="Only letters are allowed" required>
            </div>
            <div class="input">
                <span>Your Number</span>
                <input type="text" id="phone" name="phone" placeholder="Enter your phone number" pattern="9[87][0-9]{8}" title="Phone number must start with 9, followed by 8 or 7, and be 10 digits long" required>
            </div>
        </div>

        <div class="inputBox">
            <div class="input">
                <span>Your Order</span>
                <input type="text" id="order_name" name="order_name" placeholder="Enter the food name" pattern="[A-Za-z\s]+" title="Only letters are allowed" required>
            </div>
            <div class="input">
    <span>Additional food</span>
    <input type="number" name="additional_food" placeholder="Extra with food" min="0">
</div>

        </div>

        <div class="inputBox">
        <div class="input">
    <span>Your table number</span>
    <input type="number" name="table_number" min="1" max="20" placeholder="Enter your table number" required>
</div>
            <div class="input">
                <span>Your message</span>
                <textarea name="message" cols="15" rows="5" placeholder="Enter your message"></textarea>
            </div>
        </div>  

        <input type="submit" value="Order now" class="btn">
    </form>
</section>

<!--Order section ends-->


<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>Locations</h3>
            <a href="https://www.google.com/maps/place/Kathmandu+44600/@27.708936,85.243729,12z/data=!3m1!4b1!4m6!3m5!1s0x39eb198a307baabf:0xb5137c1bf18db1ea!8m2!3d27.7172453!4d85.3239605!16zL20vMDRjeDU?entry=ttu" target="_blank">Kathmandu, Nepal</a>
            <a href="https://www.google.com/maps/place/Lalitpur/@27.6574444,85.2407482,12z/data=!3m1!4b1!4m6!3m5!1s0x39eb19d3cf18ca51:0xd10ec3d53656e18f!8m2!3d27.6587525!4d85.3247183!16zL20vMDRtX3h0?entry=ttu" target="_blank">Lalitpur, Nepal</a>
            <a href="https://www.google.com/maps/place/Bhaktapur/@27.6773979,85.4244667,14z/data=!3m1!4b1!4m6!3m5!1s0x39eb1aae42806ba1:0x5449e079404e5e82!8m2!3d27.6710221!4d85.4298197!16zL20vMDJqazhk?entry=ttu" target="_blank">Bhaktapur, Nepal</a>
            <a href="https://www.google.com/maps/place/Salyan/@28.4063307,81.7605741,10z/data=!3m1!4b1!4m6!3m5!1s0x39987520490e0875:0x70bbd8232a846f83!8m2!3d28.4014325!4d82.1713632!16zL20vMDhjbTFj?entry=ttu" target="_blank">Salyan, Nepal</a>
        </div>

    

        <div class="box">
            <h3>Contact info</h3>
            <a href="#">9864148519</a>
            <a href="#">9822485166</a>
            <a href="#">9848344843</a>
            <a href="#">aakash@gmail.com</a>
            <a href="#">anita@gmail.com</a>
        </div>


        <div class="box">
            <h3>Follow us</h3>
            <a href="https://www.facebook.com/aakash.budathoki.18/" target="_blank">Facebook</a>
            <a href="https://www.instagram.com/aakashbc__/" target="_blank">Instagram</a>
            <a href="https://account.viber.com/en/account/" target="_blank">Viber</a>
            <a href="https://whatsapp.com/dl/" target="_blank">Whatsapp</a>
        </div>
        


    </div>

    <div class="credit">copyright @ 2024 by <span> Mr. Aakash and Ms. Anita</span></div>
</section>




    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="js/script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const orderButtons = document.querySelectorAll('.order-now-btn');
            const orderSection = document.querySelector('#Order');

            orderButtons.forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    orderSection.scrollIntoView({ behavior: 'smooth' });
                });
            });
        });
    </script>
</body>
</html>