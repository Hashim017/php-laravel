@extends('frontend.layouts.main')
@section('main-content')

<div class="content">
  <h1 class="purple">Contact Me</h1>
</div>
<div class="container">
  <div class="contactinfo">
    <div class="box">
      <a target="_blank" href="https://www.instagram.com/nevelookforme/">
        <button class="ig">
          <img class="ig-icon" src="{{ url('frontend/img/ig-icon.png') }}" alt="" />
          <h3>Instagram</h3>
        </button>
      </a>
    </div>
    <div class="box">
      <a target="_blank" href="https://www.facebook.com/hashim.maher.581">
        <button class="fb">
          <img class="fb-icon" src="{{ url('frontend/img/fb-icon.png') }}" alt="" />
          <h3>Facebook</h3>
        </button>
      </a>
    </div>
    <div class="box">
      <a target="_blank" href="https://wa.me/923266262050?text=I Love You ">
        <button class="wp">
          <img class="wp-icon" src="{{ url('frontend/img/wp-icon.png') }}" alt="" />
          <h3>WhatsApp</h3>
        </button>
      </a>
    </div>
    <div class="box">
      <a
        target="_blank"
        href="https://www.linkedin.com/in/muhammad-hashim-73a246262/">
        <button class="li">
          <img class="li-icon" src="{{ url('frontend/img/linkedIn-icon.jpg') }}" alt="" />
          <h3>Linked In</h3>
        </button>
      </a>
    </div>
    <div class="box" id="gmBox">
      <a
        target="_blank"
        href="https://mail.google.com/mail/u/0/#inbox?compose=new">
        <button class="gm">
          <img class="gm-icon" src="{{ url('frontend/img/gmail-icon.png') }}" alt="" />
          <h3>Email</h3>
        </button>
      </a>
      <p>chhashimi34@gmail.com</p>
    </div>
  </div>

  <div class="contactform">
    <form id="form">
      <h2>Send Message</h2>
      <div class="inputform-text">
        <input name="Name" type="text" id="name" required />
        <span>Full Name</span>
      </div>
      <div class="inputform-text">
        <input name="Email" type="text" id="email" required />
        <span>Email Or Number</span>
      </div>
      <div class="inputform-textarea">
        <textarea name="Message" rows="5" id="message" required></textarea>
        <span>Type Your Message ...</span>
      </div>
      <div class="button">
        <button class="btn" value="send">Send</button>
      </div>
    </form>
  </div>
</div>
<section class="area">
  <img src="{{ url('frontend/img/circle.gif') }}" alt="" />
  <h1><em>Code Father</em></h1>
</section>
@endsection