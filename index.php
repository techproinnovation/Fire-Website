<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LS Fire Services</title>
  <!-- Favicon (Title ke sath chhoti image/tab icon) -->
  <link rel="icon" type="image/png" href="img/logo1.png">
  <!-- CSS -->
  <link rel="stylesheet" href="CSS/style.css">
  <!-- JavaScript (galat attribute 'script' ki jagah 'src' use karo) -->
  <script src="script/script.js"></script>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- ===== loader ===== -->.
<?php  
include_once("loader.html");
?>
  <!-- ===== NAVBAR ===== -->
<?php  
include_once("header.php");
?>
<!-- ===== Sales / Stats Section ===== -->

<?php  
include_once("sale.html");
?>
  <!-- ===== ABOUT SECTION ===== -->
   <?php  
include_once("about.html");
?>

  <!-- ===== WHY CHOOSE US ===== -->
 
<?php  
include_once("whychoseos.html");
?>
  <!-- ===== EXPERTISE ===== -->
<?php  
include_once("experties.html");
?>
<!-- ===== NEW ARRIVAL SECTION ===== -->
<?php  
include_once("newarrival.html");
?>
<!-- ===== SERVICES SECTION ===== -->
<?php  
include_once("services.html");
?>


<!-- ======= TESTIMONIALS SECTION ======= -->
<?php  
include_once("testmonilas.html");
?>
<!-- ========== CONTACT SECTION ========== -->
<?php  
include_once("contact.html");
?>


<!-- ========== FOOTER SECTION ========== -->
<?php  
include_once("footer.html");
?>

  <script>
  // Counter animation
  const counters = document.querySelectorAll('.count');
  const speed = 100; // speed factor

  // const animateCounters = () => {
  //   counters.forEach(counter => {
  //     const updateCount = () => {
  //       const target = +counter.getAttribute('data-target');
  //       const count = +counter.innerText;
  //       const increment = target / speed;

  //       if (count < target) {
  //         counter.innerText = Math.ceil(count + increment);
  //         setTimeout(updateCount, 30);
  //       } else {
  //         counter.innerText = target + "+";
  //       }
  //     };
  //     updateCount();
  //   });
  // };

  // Run when section is visible
  // const section = document.querySelector('.stats-section');
  // const observer = new IntersectionObserver(entries => {
  //   if (entries[0].isIntersecting) {
  //     animateCounters();
  //     observer.disconnect();
  //   }
  // });
  // observer.observe(section);



// footer


</script>
</body>
</html>
