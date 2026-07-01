/*=====================================
AOS
=====================================*/

AOS.init({
    duration: 1000,
    once: true,
    offset: 120
});


/*=====================================
TYPING EFFECT
=====================================*/

const words = [
    "Full Stack Developer",
    "Laravel Developer",
    "Frontend Developer",
    "WordPress Developer"

];

let wordIndex = 0;
let letterIndex = 0;
let deleting = false;

const typing = document.getElementById("typing");

function typeEffect() {

    if (!typing) return;

    const current = words[wordIndex];

    if (!deleting) {

        typing.textContent = current.substring(0, letterIndex++);

        if (letterIndex > current.length) {

            deleting = true;

            setTimeout(typeEffect, 1500);

            return;
        }

    } else {

        typing.textContent = current.substring(0, letterIndex--);

        if (letterIndex < 0) {

            deleting = false;

            wordIndex++;

            if (wordIndex >= words.length) {

                wordIndex = 0;

            }

        }

    }

    setTimeout(typeEffect, deleting ? 60 : 100);

}

typeEffect();


/*=====================================
CUSTOM CURSOR
=====================================*/

const cursor = document.querySelector(".cursor");
const cursor2 = document.querySelector(".cursor2");

document.addEventListener("mousemove", (e) => {

    cursor.style.left = e.clientX + "px";
    cursor.style.top = e.clientY + "px";

    cursor2.style.left = e.clientX + "px";
    cursor2.style.top = e.clientY + "px";

});


/*=====================================
CURSOR HOVER
=====================================*/

const links = document.querySelectorAll("a,.btn,.project-card,.skill-card");

links.forEach(item => {

    item.addEventListener("mouseenter", () => {

        cursor2.style.transform = "translate(-50%,-50%) scale(1.7)";
        cursor2.style.borderColor = "#c57b34";

    });

    item.addEventListener("mouseleave", () => {

        cursor2.style.transform = "translate(-50%,-50%) scale(1)";
        cursor2.style.borderColor = "#215a55";

    });

});


/*=====================================
STICKY HEADER
=====================================*/

const header = document.querySelector("header");

window.addEventListener("scroll", () => {

    if (window.scrollY > 50) {

        header.style.background = "rgba(255,255,255,.75)";
        header.style.boxShadow = "0 10px 30px rgba(0,0,0,.08)";

    } else {

        header.style.background = "rgba(255,255,255,.25)";
        header.style.boxShadow = "none";

    }

});


/*=====================================
ACTIVE MENU
=====================================*/

const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll("nav ul li a");

window.addEventListener("scroll", () => {

    let current = "";

    sections.forEach(section => {

        const top = section.offsetTop - 150;

        if (pageYOffset >= top) {

            current = section.getAttribute("id");

        }

    });

    navLinks.forEach(link => {

        link.classList.remove("active");

        if (link.getAttribute("href") == "#" + current) {

            link.classList.add("active");

        }

    });

});


/*=====================================
SMOOTH SCROLL
=====================================*/

document.querySelectorAll('a[href^="#"]').forEach(anchor => {

    anchor.addEventListener("click", function(e) {

        e.preventDefault();

        document.querySelector(this.getAttribute("href")).scrollIntoView({

            behavior: "smooth"

        });

    });

});


/*=====================================
COUNTER
=====================================*/

const counters = document.querySelectorAll(".counter-box h2");

const runCounter = (counter) => {

    const target = parseInt(counter.innerText);

    let count = 0;

    const speed = target / 100;

    const update = () => {

        count += speed;

        if (count < target) {

            counter.innerText = Math.ceil(count) + "+";

            requestAnimationFrame(update);

        } else {

            counter.innerText = target + "+";

        }

    }

    update();

}

const observer = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            runCounter(entry.target);

            observer.unobserve(entry.target);

        }

    });

});

counters.forEach(counter => {

    observer.observe(counter);

});


/*=====================================
FLOATING HERO IMAGE
=====================================*/

const hero = document.querySelector(".hero-card");

if (hero) {

    setInterval(() => {

        hero.animate([

            {

                transform: "translateY(0px)"

            },

            {

                transform: "translateY(-10px)"

            },

            {

                transform: "translateY(0px)"

            }

        ], {

            duration: 3000

        });

    }, 3000);

}


/*=====================================
PROJECT HOVER
=====================================*/

const cards = document.querySelectorAll(".project-card");

cards.forEach(card => {

    card.addEventListener("mousemove", (e) => {

        const rect = card.getBoundingClientRect();

        const x = e.clientX - rect.left;

        const y = e.clientY - rect.top;

        card.style.background =
            `radial-gradient(circle at ${x}px ${y}px,
        rgba(197,123,52,.20),
        rgba(255,255,255,.85))`;

    });

    card.addEventListener("mouseleave", () => {

        card.style.background = "rgba(255,252,245,.82)";

    });

});


/*=====================================
SKILL CARD FLOAT
=====================================*/

const skills = document.querySelectorAll(".skill-card");

skills.forEach(card => {

    card.addEventListener("mousemove", (e) => {

        const x = e.offsetX;
        const y = e.offsetY;

        card.style.transform =
            `rotateX(${-(y-80)/15}deg)
         rotateY(${(x-80)/15}deg)
         translateY(-8px)`;

    });

    card.addEventListener("mouseleave", () => {

        card.style.transform = "rotateX(0) rotateY(0)";

    });

});


/*=====================================
BACK TO TOP
=====================================*/

const topBtn = document.createElement("div");

topBtn.innerHTML = "<i class='ri-arrow-up-line'></i>";

topBtn.className = "top-btn";

document.body.appendChild(topBtn);

topBtn.style.cssText = `
position:fixed;
bottom:30px;
right:30px;
width:55px;
height:55px;
background:#215a55;
color:#fff;
display:flex;
justify-content:center;
align-items:center;
border-radius:50%;
font-size:24px;
cursor:pointer;
opacity:0;
transition:.4s;
z-index:999;
`;

window.addEventListener("scroll", () => {

    if (scrollY > 400) {

        topBtn.style.opacity = "1";

    } else {

        topBtn.style.opacity = "0";

    }

});

topBtn.onclick = () => {

    window.scrollTo({

        top: 0,

        behavior: "smooth"

    });

}


/*=====================================
PRELOADER
=====================================*/

window.addEventListener("load", () => {

    document.body.classList.add("loaded");

});


console.log("Portfolio Loaded Successfully 🚀");