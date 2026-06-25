<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="..\css\contactus.css">
</head>
<body>
    <section class="contact">
        <h2>Contact Me!</h2>
  
    <!--Tampilan contact us-->
    <form action="#">
        <div class="input-box">
            <div class="input-field field">
                <input type="text" placeholder="Full Name" id="name"
                class="item" autocomplete="off">
                <div class="error-txt">Full Name can't be blank </div>
            </div>
            <div class="input-field field">
                <input type="text" placeholder="Email Addreas" id="name" 
                class="item" autocomplete="off">
                <div class="error-txt">Email Addreass can't be blank </div>
            </div>
        </div>
        <div class="input-box">
            <div class="input-field field">
                <input type="text" placeholder="Phone Number" id="phone"
                class="item" autocomplete="off">
                <div class="error-txt">Phone Number can't be blank </div>
            </div>
            <div class="input-field field">
                <input type="text" placeholder="Subject" id="subject" 
                class="item" autocomplete="off">
                <div class="error-txt">Subject can't be blank </div>
            </div>
        </div>
        <div class="textarea-field field">
            <textarea name="" id="messege" cols="30" rows="10"
            placeholder="Your Messege" class="item" autocomplete="off"></textarea>
            <div class="error-txt">Messege can't be blank </div>
        </div>
         <!--Button Messege-->
        <button type="submit">Send Messege</button>
    </form>
  </section>
    <script src="script.js"></script>
</body>
</html>