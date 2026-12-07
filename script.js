document.addEventListener("DOMContentLoaded", () => {


    /* ================= LOADER ================= */

    const loader =
        document.getElementById("loader");

    window.addEventListener("load", () => {

        setTimeout(() => {

            loader.classList.add("hide");

        }, 700);

    });


    /* ================= MOBILE MENU ================= */

    const menuToggle =
        document.getElementById("menuToggle");

    const mainNav =
        document.getElementById("mainNav");


    if (menuToggle) {

        menuToggle.addEventListener(
            "click",
            () => {

                mainNav.classList.toggle("active");

            }
        );

    }


    /* ================= CLOSE MOBILE MENU ================= */

    document.querySelectorAll(
        "#mainNav a"
    ).forEach(link => {

        link.addEventListener(
            "click",
            () => {

                mainNav.classList.remove(
                    "active"
                );

            }
        );

    });


    /* ================= SCROLL REVEAL ================= */

    const revealElements =
        document.querySelectorAll(".reveal");


    const revealObserver =
        new IntersectionObserver(
            (entries) => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add(
                            "show"
                        );

                        revealObserver.unobserve(
                            entry.target
                        );

                    }

                });

            },
            {
                threshold: 0.12
            }
        );


    revealElements.forEach(element => {

        revealObserver.observe(element);

    });


    /* ================= 3D MOUSE EFFECT ================= */

    const scene =
        document.getElementById(
            "mechanicalScene"
        );


    if (scene) {

        document.addEventListener(
            "mousemove",
            (event) => {

                const x =
                    (event.clientX /
                    window.innerWidth) - 0.5;

                const y =
                    (event.clientY /
                    window.innerHeight) - 0.5;


                const rotateY =
                    x * 12;

                const rotateX =
                    y * -12;


                scene.style.transform =
                    `
                    translateY(-50%)
                    rotateX(${rotateX}deg)
                    rotateY(${rotateY}deg)
                    `;

            }
        );

    }


    /* ================= CARD 3D TILT ================= */

   /* =====================================================
   HIGH-END 3D CARD EFFECT
===================================================== */

const cards =
    document.querySelectorAll(
        ".category-card, .product-card"
    );

cards.forEach(function(card) {

    card.addEventListener(
        "mousemove",
        function(event) {

            const rect =
                card.getBoundingClientRect();

            const x =
                event.clientX - rect.left;

            const y =
                event.clientY - rect.top;

            const centerX =
                rect.width / 2;

            const centerY =
                rect.height / 2;

            const rotateY =
                ((x - centerX) / centerX) * 8;

            const rotateX =
                ((y - centerY) / centerY) * -8;

            const moveX =
                ((x - centerX) / centerX) * 4;

            const moveY =
                ((y - centerY) / centerY) * 4;

            card.style.transform =
                `
                perspective(1200px)
                translateY(-18px)
                translateX(${moveX}px)
                translateY(${moveY}px)
                rotateX(${rotateX}deg)
                rotateY(${rotateY}deg)
                scale(1.025)
                `;

        }
    );


    card.addEventListener(
        "mouseleave",
        function() {

            card.style.transform = "";

        }
    );

});
    /* ================= NAVBAR SCROLL ================= */

    const navbar =
        document.querySelector(".navbar");


    window.addEventListener(
        "scroll",
        () => {

            if (window.scrollY > 50) {

                navbar.style.background =
                    "rgba(3,3,3,.96)";

            } else {

                navbar.style.background =
                    "rgba(5,5,5,.72)";

            }

        }
    );


});

<script>

/* =========================================================
   3D INDUSTRIAL MOUSE CURSOR
========================================================= */

const cursor =
    document.getElementById("cursor3d");

const cursorRing =
    document.getElementById("cursorRing");


let mouseX = window.innerWidth / 2;
let mouseY = window.innerHeight / 2;

let cursorX = mouseX;
let cursorY = mouseY;

let ringX = mouseX;
let ringY = mouseY;


/* Mouse Position */

document.addEventListener(
    "mousemove",
    function(e) {

        mouseX = e.clientX;
        mouseY = e.clientY;

        createParticle(
            mouseX,
            mouseY
        );

    }
);


/* Smooth Cursor Animation */

function animateCursor() {

    cursorX +=
        (mouseX - cursorX) * 0.28;

    cursorY +=
        (mouseY - cursorY) * 0.28;


    ringX +=
        (mouseX - ringX) * 0.10;

    ringY +=
        (mouseY - ringY) * 0.10;


    cursor.style.transform =
        `translate3d(
            ${cursorX}px,
            ${cursorY}px,
            0
        ) translate(-50%, -50%)`;


    cursorRing.style.transform =
        `translate3d(
            ${ringX}px,
            ${ringY}px,
            0
        ) translate(-50%, -50%)`;


    requestAnimationFrame(
        animateCursor
    );

}


animateCursor();


/* =========================================================
   PARTICLE TRAIL
========================================================= */

let particleTimer = 0;

function createParticle(x, y) {

    particleTimer++;

    if (particleTimer % 3 !== 0) {
        return;
    }


    const particle =
        document.createElement("div");

    particle.className =
        "cursor-particle";


    particle.style.left =
        x + "px";

    particle.style.top =
        y + "px";


    const px =
        (Math.random() - .5) * 50;

    const py =
        (Math.random() - .5) * 50;


    particle.style.setProperty(
        "--px",
        px + "px"
    );

    particle.style.setProperty(
        "--py",
        py + "px"
    );


    document.body.appendChild(
        particle
    );


    setTimeout(
        () => {
            particle.remove();
        },
        700
    );

}


/* =========================================================
   HOVER EFFECT
========================================================= */

const hoverElements =
    document.querySelectorAll(
        "a, button, .category-card, .product-card, input, textarea"
    );


hoverElements.forEach(
    function(element) {

        element.addEventListener(
            "mouseenter",
            function() {

                cursor.classList.add(
                    "hover"
                );

            }
        );


        element.addEventListener(
            "mouseleave",
            function() {

                cursor.classList.remove(
                    "hover"
                );

            }
        );

    }
);


/* =========================================================
   CLICK EFFECT
========================================================= */

document.addEventListener(
    "mousedown",
    function() {

        cursor.classList.add(
            "click"
        );

    }
);


document.addEventListener(
    "mouseup",
    function() {

        cursor.classList.remove(
            "click"
        );

    }
);


/* =========================================================
   MAGNETIC BUTTON EFFECT
========================================================= */

const magneticElements =
    document.querySelectorAll(
        ".btn-primary, .btn-secondary, .nav-quote"
    );


magneticElements.forEach(
    function(element) {

        element.addEventListener(
            "mousemove",
            function(e) {

                const rect =
                    element.getBoundingClientRect();


                const x =
                    e.clientX -
                    rect.left -
                    rect.width / 2;


                const y =
                    e.clientY -
                    rect.top -
                    rect.height / 2;


                element.style.transform =
                    `translate(
                        ${x * .15}px,
                        ${y * .15}px
                    )`;

            }
        );


        element.addEventListener(
            "mouseleave",
            function() {

                element.style.transform =
                    "";

            }
        );

    }
);


/* =========================================================
   3D CARD MOUSE EFFECT
========================================================= */

const cards =
    document.querySelectorAll(
        ".category-card, .product-card"
    );


cards.forEach(
    function(card) {

        card.addEventListener(
            "mousemove",
            function(e) {

                const rect =
                    card.getBoundingClientRect();


                const x =
                    e.clientX -
                    rect.left;


                const y =
                    e.clientY -
                    rect.top;


                const centerX =
                    rect.width / 2;


                const centerY =
                    rect.height / 2;


                const rotateX =
                    ((y - centerY) /
                    centerY) * -5;


                const rotateY =
                    ((x - centerX) /
                    centerX) * 5;


                card.style.transform =
                    `translateY(-10px)
                     perspective(800px)
                     rotateX(${rotateX}deg)
                     rotateY(${rotateY}deg)`;


            }
        );


        card.addEventListener(
            "mouseleave",
            function() {

                card.style.transform =
                    "";

            }
        );

    }
);


/* =========================================================
   HIDE CURSOR WHEN LEAVING WINDOW
========================================================= */

document.addEventListener(
    "mouseleave",
    function() {

        cursor.style.opacity = "0";

        cursorRing.style.opacity = "0";

    }
);


document.addEventListener(
    "mouseenter",
    function() {

        cursor.style.opacity = "1";

        cursorRing.style.opacity = "1";

    }
);

</script>