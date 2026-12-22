# Colour and design

Sach pehle: rangon ka "har rang ka ek matlab" wala zyaadatar research **kamzor** hai. Pakki cheezein: contrast, padhna aasaan, layout saaf. Brand rang: `.github/copilot-instructions.md` (orange/amber primary, emerald buttons, slate neutrals).

### 1. Contrast padhne ke liye (pakka)
- Kya: text aur background me kam se kam 4.5:1 contrast (bade text 3:1).
- Saboot: pakka (WCAG standard, low-vision research).
- Source: [library/wcag-contrast.md](../library/wcag-contrast.md).
- Daan me: halke orange par safed chhota text -> gehra text ya gehra button.
- Kahan NAHI: "brand rang" ke naam par contrast tod dena.

### 2. Rang ka matlab sandarbh se aata hai (kamzor)
- Kya: laal = khatra/jaldi, hara = theek jaise jod sanskriti aur sandarbh par nirbhar hain; lab ke nateeje asli page par kam dikhte hain.
- Saboot: kamzor (Elliot & Maier 2014 khud kehte hain research shuruaati hai).
- Source: [library/elliot-maier-colour-review.md](../library/elliot-maier-colour-review.md).
- Daan me: button rang emerald hi rahe; "laal button se zyada click" jaisa A/B dawa bina apne data ke mat maano.
- Kahan NAHI: laal "Urgent" badge se jaldi ka ehsaas banana jab jaldi asli na ho.

### 3. Button alag dikhe (pakka-theek)
- Kya: main button baaki cheezon se alag rang/aakar ka ho, aas paas jagah ho; ek screen par ek main button.
- Saboot: theek-thaak (NN/g, eye-tracking).
- Source: [library/nngroup-articles.md](../library/nngroup-articles.md); Krug ([library](../library/krug-dont-make-me-think.md)).
- Daan me: product page par "Donate" ek hi emerald button; "Learn more" saada link.
- Kahan NAHI: har card par 2-3 ek jaise bade button.

### 4. Mobile pehle (pakka)
- Kya: zyaadatar donor phone par aate hain; 375px par pehli screen me kaam aur button dikhe; tap area ~44px.
- Saboot: pakka (WCAG 2.2 target size, NN/g mobile research).
- Source: [library/wcag-contrast.md](../library/wcag-contrast.md), [library/nngroup-articles.md](../library/nngroup-articles.md).
- Daan me: har naye kaam ki jaanch 375 aur 1366 par (overflow 0).
- Kahan NAHI: desktop par sundar par phone par tooti tabel.

### 5. Visual hierarchy: ek nazar me kya zaroori (pakka-theek)
- Kya: log page ko padhte nahi, scan karte hain (F-pattern); heading, bold aur chhote para scanning me madad karte hain.
- Saboot: pakka (NN/g eye-tracking).
- Source: [library/krug-dont-make-me-think.md](../library/krug-dont-make-me-think.md).
- Daan me: "What / Cost / Where / How" box isi ka achha namuna.
- Kahan NAHI: har line bold.

### 6. Asli photo, stock nahi (theek-thaak)
- Kya: log stock photo pehchaan kar unhe nazarandaaz karte hain; asli kaam ki photo dhyaan aur bharosa paati hai.
- Saboot: theek-thaak (NN/g eye-tracking on images).
- Source: [library/nngroup-articles.md](../library/nngroup-articles.md).
- Daan me: ration-kits-head-office photo (asli kits, koi chehra nahi).
- Kahan NAHI: AI ya stock photo ko apna kaam batana.

### 7. Kam hi zyada (theek-thaak)
- Kya: kam cheezein = kam soch; khaali jagah padhne me madad karti hai.
- Saboot: theek-thaak (cognitive load, Krug).
- Source: [library/krug-dont-make-me-think.md](../library/krug-dont-make-me-think.md).
- Daan me: naya section jodne se pehle poochho: kya koi purana hissa yahi kaam pehle se kar raha hai?
- Kahan NAHI: zaroori jaankari (Terms note, India-only line) hataana "saaf dikhne" ke liye.
