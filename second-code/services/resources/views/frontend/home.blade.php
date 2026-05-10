@extends('frontend.layouts.main')
@section('main-content')
<main>
  <section id="main">
    <div class="left-content parent">
      <div id="about">
        Hello!
        <div>My name is <span class="purple">Hashim</span>.</div>
        <div>
          I'm a professional and passionate
          <span id="element" class="purple"></span>
        </div>
      </div>
      <div class="child">
        <a target="_blank" href="https://github.com/Hashim017/">
          <button class="btn" value="Visit">
            <h4>Visit GITHUB Profile</h4>
          </button>
        </a>
      </div>
    </div>
    <div class="right-content">
      <img id="main-bg" src="{{url('frontend/img/main-bg.gif')}}" alt="" />
    </div>
  </section>
  <hr class="hr" />
</main>
<section id="experience">
  <span class="grey">What I have done so far</span>
  <h1>My Experience</h1>
  <div class="box">
    <div class="vertical">
      <img src="{{url('frontend/img/cPlus_icon.png')}}" alt="" />
      <div class="headings sky">C/C++</div>
      <div class="explain">
        I have enough experience in writing C and C++ code as I designed
        many softwares that meet the needs of users.
      </div>
    </div>
    <div class="vertical">
      <img src="{{url('frontend/img/c-sharp-icon.png')}}" alt="" />
      <div class="headings sky">C#</div>
      <div class="explain">
        I also have experience in writing C# language code and I designed
        many softwares that meet the needs of users too.
      </div>
    </div>
    <div class="vertical">
      <img src="{{url('frontend/img/html-icon.png')}}" alt="" />
      <div class="headings sky">HTML/CSS</div>
      <div class="explain">
        I am experienced HTML and CSS web developer and I also completed
        many projects efficiently.
      </div>
    </div>
    <div class="vertical">
      <img src="{{url('frontend/img/c-sharp-dektop-icon.png')}}" alt="" />
      <div class="headings sky">C#(Desktop App Developer)</div>
      <div class="explain">
        I have expertise in developing desktop applications in c# as I
        designed many applications and games in this framework.
      </div>
    </div>
    <div class="vertical">
      <img src="{{url('frontend/img/node-icon.png')}}" alt="" />
      <div class="headings sky">Node.js</div>
      <div class="explain">
        I also have experience in maintaining and deploying network
        applications and managing data using 'Node.js'. I also develop
        crucial back-end components.
      </div>
    </div>
  </div>
</section>

@endsection