<?php
// Start the session
session_start();
// Set title
$title = 'Home';
// Load the header
include_once 'inc/head.php';
?>
    <div class="span3">
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Adipisci labore laborum consectetur architecto culpa autem ullam quasi tenetur enim, fuga aliquid iste nesciunt error earum aut, praesentium nobis, cumque ducimus rerum animi quo sit nulla a similique veritatis. Fugiat asperiores molestias, et eligendi totam natus laborum ipsum nam distinctio, at dolor, ad ipsam ex fuga quidem quibusdam iusto suscipit! Soluta?</p>
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Adipisci labore laborum consectetur architecto culpa autem ullam quasi tenetur enim, fuga aliquid iste nesciunt error earum aut, praesentium nobis, cumque ducimus rerum animi quo sit nulla a similique veritatis. Fugiat asperiores molestias, et eligendi totam natus laborum ipsum nam distinctio, at dolor, ad ipsam ex fuga quidem quibusdam iusto suscipit! Soluta?</p>
    </div>
    <div class="span3">
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Adipisci labore laborum consectetur architecto culpa autem ullam quasi tenetur enim, fuga aliquid iste nesciunt error earum aut, praesentium nobis, cumque ducimus rerum animi quo sit nulla a similique veritatis. Fugiat asperiores molestias, et eligendi totam natus laborum ipsum nam distinctio, at dolor, ad ipsam ex fuga quidem quibusdam iusto suscipit! Soluta?</p>
    </div>
    <div class="span3">
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Adipisci labore laborum consectetur architecto culpa autem ullam quasi tenetur enim, fuga aliquid iste nesciunt error earum aut, praesentium nobis, cumque ducimus rerum animi quo sit nulla a similique veritatis. Fugiat asperiores molestias, et eligendi totam natus laborum ipsum nam distinctio, at dolor, ad ipsam ex fuga quidem quibusdam iusto suscipit! Soluta?</p>
    </div>
<p></p>
<?php
    if (isset($_SESSION['logged_on'])) {
        echo '<p>Welcome back ' . $_SESSION['firstName'] . ' ' . $_SESSION['lastName'] . '</p>';
    }
?>
<?php
// Load the footer
include_once 'inc/foot.php';
?>