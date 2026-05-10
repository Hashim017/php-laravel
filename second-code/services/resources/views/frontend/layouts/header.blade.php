<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="{{url('frontend/css/homeStyle.css')}}">
  <link rel="stylesheet" href="{{url('frontend/css/projectsStyle.css')}}">
  <link rel="stylesheet" href="{{url('frontend/css/aboutStyle.css')}}">
  <link rel="stylesheet" href="{{url('frontend/css/contactStyle.css')}}">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Lacquer&family=Open+Sans:wght@300&family=PT+Serif:ital@1&display=swap"
    rel="stylesheet" />
  <title>HASHIM's PORTFOLIO</title>
</head>

<body>
  <header id="header">
    <div id="left-section">
      <span class="portfolio">PORTFOLIO OF HASHIM</span>
    </div>
    <div id="right-section">
      <nav id="navbar">
        <ul>
          <li class="options"><a href="{{ route('home') }}">Home</a></li>
          <li class="options"><a href="{{ route('projects') }}">Projects</a></li>
          <li class="options"><a href="{{ route('about') }}">About Me</a></li>
          <li class="options"><a href="{{ route('contact') }}">Contact Me</a></li>
        </ul>
      </nav>
    </div>
  </header>