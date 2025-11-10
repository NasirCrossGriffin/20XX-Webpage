//Add my name to the document after 2 and a half seconds
const body = document.body;
const TextBox = body.querySelector('.TextBox');
const Socials = body.querySelector('.HiddenSocials')
console.log(Socials);

//Handle Creator Name
const creatorName = document.createElement('div');
creatorName.className = "CreatorName";
const nameText = document.createElement('p');
nameText.textContent = "NASIR 20XX";

//Handle Creator Title
const creatorTitle = document.createElement('div');
creatorTitle.className = "CreatorTitle";
const titleText = document.createElement('p');
titleText.textContent = "TECH CONTENT CREATOR";

TextBox.appendChild(creatorName);
TextBox.appendChild(creatorTitle);

setTimeout(() => {
    creatorName.appendChild(nameText)
}, 2000);

setTimeout(() => {
    creatorTitle.appendChild(titleText)
}, 2500);

setTimeout(() => {
    Socials.setAttribute('class', 'Socials')
}, 3500);

