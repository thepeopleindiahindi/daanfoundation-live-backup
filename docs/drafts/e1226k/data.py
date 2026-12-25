# E-1226-K: one source for the review file and the old|new preview. Old text = live pages, 2026-12-25.
CR=['Pehli screen par ek parivar / insaan','Thos cheez','Hum hi kyon (asli number)','Button ke paas bharosa','Dene ki ek imaandar line','Donor ko kya milega','Ek button, kaam ka naam','Sawaalon ke jawab']
T='Registered Trust, Reg. No. 149/11-20/302 · NGO Darpan UP/2024/0462835 · Receipt by email'
W='The weight may be up to 2% more or less (±2%). We make every effort to make sure the weight is never less.'
WHERE=('Where does my money go?','Only to the cause you choose, including its direct costs such as buying, cooking, packing and delivery. This is written in our Terms, section 20.2.')
NONE='(abhi kuch nahi)'
P=[]
def page(key,name,url,rules,rn,old,new,why,blocks,todo=()): P.append(dict(key=key,name=name,url=url,rules=rules,rn=rn,old=old,new=new,why=why,blocks=blocks,todo=todo))

page('ration','Ration Kit (product)','/product/ration-kit-donation/',9,'Koi niyam nahi toota. Ek hi baat 4 jagah (About box, "What your ₹1,586 does", "About this donation", Rules).',
[.5,1,0,.5,.5,.5,.5,.5],[1,1,.5,1,1,1,1,1],
'Page sach aur saaf hai, par ek parivar nahi dikhta, "hum hi kyon" ka jawab nahi, aur button ke paas trust nahi.',
[('Hero line','₹1,586 per kit · 18 essential items','₹1,586 puts 18 essentials in one family\'s kitchen, from aata and chawal to dal, oil and spices'),
('Pehla para','Donate ration kit online and help a family in need cook at home with dignity. Your gift of ₹1,586 provides one complete ration kit of 18 essential items (about 20 kg), packed with care and handed to the family as their own. Choose how many kits you would like to give, and pay safely by Indian UPI. We will email you a receipt.','Donate ration kit online and picture one kitchen: a mother opens the kit and finds 5 kg aata, 5 kg chawal, five dals, aaloo, oil, spices and chai patti. She decides what to cook tonight. ₹1,586 gives one family all 18 items, about 20 kg, to keep as their own. '+W),
('Button','Donate','Donate a Ration Kit'),
('Button ke neeche',NONE,T),
('"About this Ration Kit" box','Simple, honest giving. Every ₹1,586 you give becomes one ration kit, delivered to a family in need.','Why give it through us. We are based in Amroha. Since 2020 our Community Kitchen has fed 100–120 people every day outside Ramadan. Our team also weighs, packs and hands over your ration kit.'),
('Dene ki line',NONE,'Sharing food with a neighbour is an old habit in Indian homes. A ration kit does the same, a little further from your door.'),
('Donor ko kya milega','For most donations, we email you updates when your kit is packed, scheduled and delivered.','You will hear from us. First a receipt with our PAN. Then, for most donations, a short mail when your kit is packed, when it is scheduled and when a family has received it.'),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1]),
('FAQ (naya)',NONE,'Which family gets my kit? One in need in and around Amroha, chosen according to need. We keep the family\'s details private, so we do not send names or face photos.')],
['"About this donation" aur "What your ₹1,586 does" hata kar ek hi box rakhein (baat wahi, 3 baar kam).'])

page('kitchen-p','Community Kitchen (product)','/product/community-kitchen/',7,'Niyam 3: "Meals are cooked every day" ke saath "outside Ramadan" nahi. "alleviating hunger across the community" bada dawa.',
[.5,1,1,.5,.5,0,.5,.5],[1,1,1,1,1,.5,1,1],
'Number achhe hain, par pehla para sanstha ke baare me hai, us insaan ke baare me nahi jo khana kha raha hai.',
[('Hero line','₹60 per meal · 100–120 people fed every day outside Ramadan','₹60 gives one person a hot evening meal · 100–120 people every day outside Ramadan'),
('Pehla para','Community Kitchen: Serving Free Meals to Those in Need. Since its establishment in 2020, Daan Foundation has operated a community kitchen dedicated to serving free, freshly cooked meals to people in need, every day outside Ramadan, without discrimination based on religion or background. Every evening, our kitchen opens its doors, ensuring that those in need receive a meal, alleviating hunger across the community','Someone finishes a day of hard work and still has no dinner. At our Community Kitchen in Amroha, that person gets a hot, freshly cooked meal, about two plates of food, whatever their religion or background. ₹60 gives one such meal. We have served 100–120 people this way every day outside Ramadan since 2020.'),
('Button','Donate','Give Hot Meals'),
('Button ke neeche',NONE,T),
('"About this donation" ka doosra para','We invite you to join us in this work and help support our Community Kitchen in Amroha. With your help, we can keep serving 100–120 people every day outside Ramadan.','₹60 is one person\'s dinner. ₹600 is dinner for ten. Give the number you are comfortable with; every meal is cooked in our own kitchen.'),
('Dene ki line',NONE,'In Indian homes, a guest is never sent away hungry. The kitchen keeps that habit for anyone who comes.'),
('Step 3','Meals are cooked every day at our Community Kitchen in Amroha, Uttar Pradesh.','Meals are cooked every day outside Ramadan at our Community Kitchen in Amroha, Uttar Pradesh.'),
('Donor ko kya milega','Once your payment is confirmed, you receive a receipt by email showing our PAN.','You get a receipt by email with our PAN. For most donations, a short mail also tells you when your gift has been used in the kitchen.'),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1]),
('FAQ (naya)',NONE,'What happens in Ramadan? The kitchen is closed and we serve iftar to fasting people instead. You can give an iftar kit for ₹91.')])

page('iftar','Ramadan Iftar (product)','/product/ramadan-iftar/',9,'Koi niyam nahi toota. Page 3 baar kit ki list dohrata hai.',
[.5,1,1,.5,.5,.5,.5,1],[1,1,1,1,1,1,1,1],
'Sawaalon ke jawab sabse achhe yahin hain. Kami: pehli line me roza kholne ka pal nahi, aur button ke paas trust nahi.',
[('Hero line','₹91 per kit · Iftar for fasting people in Amroha','₹91 gives one person their iftar in Amroha: veg biryani, dates, fruit and an egg'),
('Pehla para (button ke upar)',NONE,'A long fast is about to end. Someone who has worked all day comes to our kitchen after Asr and takes home a full iftar. ₹91 gives one such kit. In Ramadan we serve iftar to 200–300 people every day.'),
('Button','Donate','Give Iftar Kits'),
('Button ke neeche',NONE,T),
('Dene ki line',NONE,'Sharing iftar is one of the oldest kindnesses of Ramadan. You can share yours with someone you may never meet.'),
('Donor ko kya milega','For most donations, we email you a short update after your kits are put to use or reserved for Ramadan.','You will hear from us. A receipt by email with our PAN, and for most donations a short mail when your kits are reserved for Ramadan or put to use.'),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1]+' What happens to any iftar money left after Ramadan is explained in section 29.')],
['Roza-kaffarah wala note aur uske shabd waise hi rahenge.'])

page('blanket','Blanket Daan (product)','/product/blanket-daan/',7,'Niyam 6: blanket ke page par photo LIHAF ki hai. Asli blanket ki photo chahiye.',
[.5,.5,0,.5,0,.5,.5,.5],[1,.5,.5,1,1,1,1,1],
'"A warm blanket for a person in need" page par 5 baar hai, par raat, thand aur wo insaan kahin nahi.',
[('Hero line','₹385 per blanket · A warm blanket for a person in need this winter','₹385 gives one person a warm blanket for the cold nights'),
('Pehla para','Donate blanket online and share a little warmth this winter. Your gift of ₹385 provides one warm blanket to a person facing cold nights, given with care by our team. Blanket Daan is open from 1 November to 15 February. You can give by Indian UPI, and we will email you a receipt.','Donate blanket online for someone who feels the cold most after dark. ₹385 gives one person a warm blanket, handed over by our team in and around Amroha. It is help they can use from the very first night. Open from 1 November to 15 February.'),
('Button','Donate','Donate a Blanket'),
('Button ke neeche',NONE,T),
('"What your ₹385 does"','One warm blanket for one person in need this winter. Packed with care and given by our team.','One blanket, one person, one winter. The blanket is theirs to keep. Our team, which has worked in Amroha since 2020, gives it where the need is.'),
('Dene ki line',NONE,'Covering someone in the cold is one of the simplest kindnesses there is.'),
('Donor ko kya milega','You receive a receipt by email. For most donations, we email you updates when it is received, packed and distributed.','You will hear from us. A receipt with our PAN, and for most donations a short mail when your blanket is packed and when it has been given.'),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1]),
('FAQ (naya)',NONE,'What if more blankets are given than needed this season? The remaining amount is used for blankets in the next winter distribution (Terms, section 40E-1).')],
['Owner: asli blanket ki 1-2 photo (bina chehre). Blanket ka size/kapda bata dein to "Thos cheez" bhi poora ho jayega.'])

page('lihaf','Lihaf Daan (product)','/product/lihaf-daan/',9,'Koi purana niyam nahi toota. Naya D-097c: "about 3 kg" ke saath ±2% note abhi nahi.',
[.5,1,.5,.5,0,.5,.5,.5],[1,1,.5,1,1,1,1,1],
'Cheez saaf hai (3 kg, cotton, Amroha me bani), par lene wale ki raat aur dene ka ehsaas nahi.',
[('Hero line','₹450 per lihaf · A warm cotton quilt for a family in winter','₹450 gives a family one thick cotton lihaf, made in Amroha, for the coldest nights'),
('Pehla para','Lihaf daan is a warm gift for a family facing cold winter nights. Your gift of ₹450 provides one thick cotton lihaf (quilt), about 3 kg including cover, made locally in Amroha. Each family receives at most 2 lihaf. It is open from 1 November to 15 February. You can give by Indian UPI, and we will email you a receipt.','Lihaf daan is for the nights when a thin sheet is not enough. ₹450 gives a family one thick cotton lihaf, about 3 kg with its cover, filled by hand and made in Amroha. Weight may be up to 2% more or less (±2%). It is theirs to keep. Open from 1 November to 15 February.'),
('Button','Donate','Donate a Lihaf'),
('Button ke neeche',NONE,T),
('"What your ₹450 does"','One thick cotton lihaf, filled with cotton, about 3 kg including cover. Made locally in Amroha, warmer than a blanket. Given to a family in need (at most 2 lihaf per family).','One lihaf a family can sleep under this winter. Warmer than a blanket and stitched so the cotton stays in place. Each family gets at most 2, so more families are covered.'),
('Dene ki line',NONE,'A lihaf made in Amroha, given in Amroha: the work and the warmth both stay close to home.'),
('Hum hi kyon',NONE,'We have worked in Amroha since 2020. The Winter Relief photos on this page are from our own distribution in December 2026.'),
('Donor ko kya milega','For most donations, we email you updates when it is received, packed and distributed.','You will hear from us. A receipt with our PAN, and for most donations a short mail when your lihaf is packed and when a family has received it.'),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1])],
['Terms 40E me lihaf ka wazan "somewhat more or less" likha hai; ±2% se mel D-097c wale kaam me karna hoga.'])

page('wmn','Where Most Needed (product)','/product/where-most-needed/',8,'"medical needs" yahan hai, par /appeals/ kehta hai Health ke liye abhi donation nahi lete. "different parts of India" bhi bada dawa lagta hai.',
[0,.5,1,0,0,0,.5,.5],[.5,1,1,1,1,.5,1,1],
'Pehli screen par sirf ek raqam aur button. Donor ko nahi pata paisa kya banega.',
[('Hero line',NONE,'Not sure where to give? Let us put your gift where someone needs it first'),
('Pehla para','With Where Most Needed, you let our team decide where your donation helps most, for example food, ration kits, medical needs or help for a family in need.','Some days it is a hot meal. Some days it is a ration kit for a family whose kitchen is empty, or warmth on a cold night. Our team in Amroha sees the need first. Your gift goes there.'),
('Raqam ka matlab',NONE,'To give you an idea: ₹60 is one hot meal, ₹450 is one lihaf, ₹1,586 is one full ration kit. Any amount helps.'),
('Button','Donate','Give Where Most Needed'),
('Button ke neeche',NONE,T),
('Doosra para','Daan Foundation can arrange food packets, relief material and other help for people in need in different parts of India, according to need. Our Community Kitchen runs in Amroha.','Why trust us to choose. We are based in Amroha, and since 2020 our Community Kitchen has fed 100–120 people every day outside Ramadan.'),
('Dene ki line',NONE,'To give without choosing is its own kind of trust. We take it seriously.'),
('Donor ko kya milega','Pay by UPI; you receive a receipt by email.','You get a receipt by email with our PAN, and for most donations a short mail about your gift.'),
('FAQ (naya)',NONE,'Who decides, and how? Our team, according to the needs at that time: food, ration kits, winter help or help for a family. Terms, section 20.3 explains this in full.'),
('FAQ (naya)',NONE,'Can I choose the cause myself? Yes. Pick Ration Kit, Community Kitchen, Winter Relief or Iftar, and your gift is used only for that.')])

page('general','Donation – General (product)','/product/donation-general-2/',9,'Koi niyam nahi toota. Page lagbhag Where Most Needed jaisa hi hai.',
[0,.5,1,0,0,0,.5,.5],[.5,1,1,1,1,.5,1,1],
'Sabse sookha page: koi insaan nahi, raqam ka matlab nahi, trust nahi.',
[('Hero line',NONE,'One gift that keeps food, ration and warmth reaching people in Amroha'),
('Pehla para','A general donation supports Daan Foundation’s charitable work in Amroha, Uttar Pradesh: our Community Kitchen, which serves a hot, freshly cooked meal to 100–120 people in need every day outside Ramadan, help for families in need, and our seasonal programmes such as iftar in Ramadan, when we serve iftar to 200–300 people every day.','A general donation joins all our work in Amroha. One day it may be part of someone\'s hot meal. Another day it may help a family fill its kitchen. Our Community Kitchen feeds 100–120 people every day outside Ramadan, and in Ramadan we serve iftar to 200–300 people every day.'),
('Raqam ka matlab',NONE,'₹60 is one hot meal, ₹91 is one iftar kit, ₹1,586 is one full ration kit. Any amount helps.'),
('Button','Donate','Make a General Donation'),
('Button ke neeche',NONE,T),
('Dene ki line',NONE,'Small gifts, given by many people, are how a kitchen stays open.'),
('Donor ko kya milega','Pay by UPI; you receive a receipt by email.','You get a receipt by email with our PAN, and for most donations a short mail about your gift.'),
('FAQ (naya)',NONE,'Where does my money go? To our charitable work, where our team sees the need: meals, ration kits, winter help or help for a family (Terms, section 20.3).')])

page('kaffarah','Kaffarah page','/kaffarah/',9,'Text manzoor-shuda. Sirf "Orders ..." wale shabd D-098b se badlenge (neeche alag soochi).',
[.5,1,.5,0,1,1,1,1.0],[.5,1,.5,1,1,1,1,1],
'8 se thoda neeche, par manzoor-shuda text waise hi rakha (D-098a). Tareeqa, sawaal aur do mail bahut achhe hain. Sirf kami bharni hai.',
[('Card ke neeche',NONE,'Registered Trust · NGO Darpan UP/2024/0462835 · Serving Amroha since 2020')],
['Hero photo: owner bhejein (bina chehre).','"N kaffarahs given since ..." line tabhi, jab pehle Sunday ke baad asli ginti ho. Abhi naye tareeqe se 0 ada hue hain.','"Ada ho gaya" mail me us Sunday ki ek photo (bina chehre): photo kaun lega aur kab daalega, ye tay karna hoga.'])

page('6812','Kaffarah (product 6812)','/product/fidyah-kaffarah/',8,'D-098b: "Orders received", "Saturday orders" donor ko dikhta hai.',
[.5,1,0,0,.5,1,1,.5],[1,1,.5,1,1,1,1,1],
'Sahi hai par chhota: bharosa aur "kyon hum" sirf /kaffarah/ par hai.',
[('Hero line','Two full meals for each of 10 people in need, cooked fresh and delivered to their homes.','You broke an oath and want to put it right. ₹2,400 gives two full meals to each of the same 10 people in need, cooked fresh and taken to their homes.'),
('Card ke neeche',NONE,'Registered Trust · NGO Darpan UP/2024/0462835 · Serving Amroha since 2020'),
('Line 2','Each person gets both meals. We never give 1 meal each to 20 people.','The same 10 people get both meals. We never give 1 meal each to 20 people. We hold your payment as an amanat and use it only for kaffarah meals.'),
('Line 3 (din)','Our set day is Sunday. Orders received up to Friday night go to the coming Sunday. Saturday orders go to the Sunday after. The payment must also be confirmed by Saturday night; otherwise the kaffarah goes to the Sunday after.','Our set day is Sunday. If you give your kaffarah by Friday 11:59 PM, the meals are given on the coming Sunday. If you give it on Saturday, the meals are given on the Sunday after. The payment must also be confirmed by Saturday night; otherwise the kaffarah goes to the Sunday after.'),
('Link','How kaffarah works · Kaffarah Terms','Why 10 people and 20 meals, with the Deoband fatwas · Kaffarah Terms')])

page('donate','Donate form','/donate/',8,'"256-bit encryption" jaisa takneeki dawa naye text me mana hai (trust 7).',
[.5,1,0,.5,.5,.5,.5,1],[.5,1,1,1,.5,1,1,1],
'Form saaf hai. Par trust sirf aakhri step par hai, aur "Continue" se pehle donor ko nahi dikhta ki paisa kya karega.',
[('Upar ki line','Thank you for thinking of someone in need. You can give by UPI from within India, and every confirmed donation gets a receipt by email.','Thank you for thinking of someone in need. Your gift could be a hot meal, a family\'s ration or a warm blanket. Choose below and give by UPI from within India.'),
('Upar ki line ke neeche',NONE,T),
('Raqam ke neeche (chune cause ke hisaab se)','₹385 = 1 blanket · ₹450 = 1 lihaf · ₹1,586 = 1 ration kit · ₹60 = 1 meal','Your ₹1,586 gives one family 18 kitchen essentials. / Your ₹300 gives 5 people a hot meal. / Your ₹385 gives one person a warm blanket.'),
('Continue ke upar',NONE,'Since 2020 our Community Kitchen has fed 100–120 people every day outside Ramadan. Your gift is used only for the cause you choose.'),
('Button (step 1)','Continue — ₹1,000','Continue with ₹1,000'),
('Button (aakhri)','Confirm Donation','Confirm My Donation of ₹1,000'),
('Confirm ke neeche','🔒 256-bit encryption — your information is secure','What happens next: our team checks your payment and emails your receipt. For most donations, we also mail you when your gift is put to use.')],
['India niyam (State, PIN, mobile) aur Terms ka tick bilkul nahi chhuenge.'])

page('kitchen','Community Kitchen page','/community-kitchen/',6,'Niyam 3: "Every single evening", "every single day" 4 jagah bina "outside Ramadan". Niyam 2: "hunger-free India where no one is left behind", "trusted and beloved institution".',
[1,1,1,.5,1,.5,.5,.5],[1,1,1,1,1,1,1,1],
'Paanch asli kahaniyan (owner ne sach bataya) is page ki taakat hain, par bahut neeche chhupi hain. Beech me bhaari shabd.',
[('Hero line','Serving Free Meals With Dignity & Compassion','A hot evening meal for anyone in need'),
('"A Daily Mission" para','Daan Foundation\'s Community Kitchen in Amroha is a daily mission to fight hunger. Every single evening, our dedicated team prepares and distributes freshly cooked meals, so that more people in need get a hot meal. What began as a small iftar distribution effort during Ramadan 2020 has blossomed into a regular feeding programme that serves 100–120 people every day outside Ramadan.','It began with a small iftar distribution in Ramadan 2020. Today our kitchen in Amroha gives a hot, freshly cooked meal to 100–120 people every day outside Ramadan.'),
('Kahaniyan','"Stories of Hope" page ke aakhri hisse me','Wahi paanch kahaniyan, shabd waise hi, bas "What your ₹60 does" ke theek baad. Pehli: Rafiq, daily wage labourer.'),
('"Our commitment" vakya','Our commitment to inclusive service has made the Community Kitchen a trusted and beloved institution in the communities we serve.','Anyone who comes in need is served, whatever their caste, religion or background.'),
('"Hunger Is a Daily Struggle"','For many people, hunger is not a temporary inconvenience but a daily struggle that affects every aspect of life. The inability to afford even one square meal forces families to make impossible choices between food, medicine, and education for their children. This harsh reality is what drives our Community Kitchen to operate with unwavering dedication every single day.','When a day\'s wages are small, dinner is often the first thing to go. A free hot meal means that money can go to medicine, rent or a child\'s school. That is why we cook every day outside Ramadan.'),
('"A Vision for the Future"','With your support, we can scale our operations, improve our infrastructure, and reach even more vulnerable communities. Every contribution, no matter how small, brings us one step closer to a hunger-free India where no one is left behind.','Our aim is simple: keep this kitchen in Amroha cooking every day outside Ramadan. ₹60 is one more person\'s dinner.'),
('Button','Support the Kitchen →','Give Hot Meals (₹60 each) →'),
('Button ke neeche',NONE,T),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1]),
('FAQ (naya)',NONE,'Will I hear back? You get a receipt by email. For most donations, a short mail also tells you when your gift has been used in the kitchen.')])

page('hub','Ration kit page (article ke upar ka hissa)','/ration-kit-distribution-india/',7,'"Three Ways to Give Ration Kits ... These three are kept completely separate": ab ek hi tareeka bacha hai, line galat hai. "consistent, monthly support" ek vaada lagta hai jo hum nahi karte.',
[.5,1,1,.5,.5,.5,1,.5],[1,1,.5,1,1,1,1,1],
'Trust ki table achhi hai par button se bahut door. Upar ka hissa "program" ki bhasha me hai.',
[('Pehla para','Ration kit donation is a simple, kind way to stand beside a family in need. With ₹1,586, you give one family a complete kit of 18 essential items (about 20 kg), such as aata, chawal, dal, oil, cheeni and spices. Our team packs it with care and hands it over with respect, all year. You can give by Indian UPI, and we will email you a receipt.','Ration kit donation is a simple way to stand beside one family. ₹1,586 fills their kitchen with 18 essentials: aata, chawal, five dals, oil, cheeni, spices and more, about 20 kg. They cook what they like, at home, together. '+W),
('Button ke neeche',NONE,T),
('"About this Ration Kit" box','Simple, honest giving. Every ₹1,586 you give becomes one ration kit, delivered to a family in need.','Why through us. We are based in Amroha. Our team weighs every kit, packs it and hands it to the family as their own. For most donations, we mail you when it is packed, scheduled and delivered.'),
('"Beyond Ramadan" para','Beyond Ramadan, hunger does not take a break – and neither do we. Our monthly ration kit distribution program is designed to bring steady, dignified relief to families who struggle to arrange even one full meal a day.','A kitchen needs aata in every month, not only in Ramadan. So we give ration kits all year, according to need.'),
('"Why Monthly Ration Kits Matter" ka doosra para','That is why Daan Foundation runs a community kitchen and ration kit model that provides consistent, monthly support instead of a single donation.','That is why we do two things in Amroha: a kitchen that cooks every day outside Ramadan, and ration kits for families, all year.'),
('"Three Ways to Give Ration Kits"','Ration Kit: give complete ration kits through Ration Kit Donation. Kits are given to families based on need. These three are kept completely separate.','How to give a ration kit. Give one or more complete kits on the Ration Kit Donation page. Kits are given to families according to need.'),
('Dene ki line',NONE,'Sharing food with a neighbour is an old habit in Indian homes. This is the same habit, by UPI.'),
('FAQ (naya)',NONE,WHERE[0]+' '+WHERE[1])],
['H1, title aur meta waise hi.'])

page('appeals','Appeals','/appeals/',7,'Meta description: "Current emergency appeals ... urgent relief efforts ... across India" (niyam 2). Text theek hai.',
[.5,1,1,0,.5,0,1,0],[.5,1,1,1,.5,1,1,.5],
'Card saaf hain, par upar koi wajah nahi aur poore page par trust ka ek shabd nahi.',
[('Upar ki line','Your donations provide food and warmth to people in need.','A hot meal, a full kitchen, a warm night. Choose what you would like to give someone today.'),
('Upar ki line ke neeche',NONE,T),
('Winter Relief card','A warm blanket for a person in need this winter, or a cotton lihaf for harsh cold.','For someone who feels the cold most after dark: a warm blanket, or a thick cotton lihaf made in Amroha.'),
('Ration card','For many families, putting food on the table every day is a struggle. Your ration kit brings them 18 essential items (about 20 kg): grains, pulses, oil, spices and daily essentials, handed over by our team with respect.','Aata, chawal, five dals, oil, spices and more: 18 essentials for one family to cook at home. About 20 kg; weight may be up to 2% more or less (±2%).'),
('Kitchen card','Every day outside Ramadan, our Community Kitchen in Amroha serves a hot, freshly cooked meal to 100–120 people in need.','₹60 gives someone in Amroha a hot dinner. We serve 100–120 people every day outside Ramadan.'),
('Kitchen button','Donate Now','Give Hot Meals'),
('Page ke neeche',NONE,'What you get back: a receipt by email with our PAN and, for most donations, a short mail when your gift is put to use. Your gift is used only for the cause you choose.'),
('Meta (sirf owner ki alag haan se)','Current emergency appeals from Daan Foundation -- support our Community Kitchen and other urgent relief efforts serving vulnerable families across India.','Current appeals from Daan Foundation, Amroha: ration kits for families, hot meals at our Community Kitchen, winter blankets and lihaf. Give by Indian UPI.')])

page('home','Home: donate box','/ (Make a Donation)',8,'Blanket pehle se chuna hua hai (niyam nahi toota, par donor ka chunav hona chahiye).',
[0,1,0,1,.5,0,.5,0],[.5,1,1,1,.5,.5,1,1],
'₹500, ₹1000 jaise number kisi insaan se nahi jude. Box kahin bhi laga ho sakta tha.',
[('Upar ki line','Your kindness, big or small, helps someone today','Who would you like to help today?'),
('Raqam ke neeche','₹385 = 1 blanket · ₹450 = 1 lihaf · ₹1,586 = 1 ration kit · ₹60 = 1 meal','₹60 gives one person a hot meal · ₹385 a warm blanket · ₹450 a cotton lihaf · ₹1,586 fills one family\'s kitchen'),
('Cause','Blanket pehle se chuna','"Choose a cause" se shuru'),
('Button','Donate Now','Continue to Donate'),
('Button ke neeche','Secure · Registered Trust · NGO Darpan','Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email · Since 2020, 100–120 people fed every day outside Ramadan. Your gift is used only for the cause you choose.')],
['Yahi box product pages ke neeche bhi hai. Wahan hata dein: page par do alag donate rakhne se donor bhatakta hai.'])

ORD=[
('/kaffarah/ "When your kaffarah is given"','Orders placed by Friday 11:59 PM (IST) are given on the coming Sunday.','If you give your kaffarah by Friday 11:59 PM (IST), the meals are given on the coming Sunday.'),
('/kaffarah/ (wahi hissa)','Orders placed on Saturday are given on the Sunday after.','If you give it on Saturday, the meals are given on the Sunday after.'),
('/kaffarah/ Hindi','शुक्रवार रात 11:59 बजे तक की बुकिंग (और शनिवार रात तक पक्की पेमेंट) उसी इतवार को','शुक्रवार रात 11:59 बजे तक कफ़्फ़ारा देने पर (और शनिवार रात तक पेमेंट पक्की होने पर) खाना उसी इतवार को'),
('Product 6812','Orders received up to Friday night go to the coming Sunday. Saturday orders go to the Sunday after.','If you give your kaffarah by Friday 11:59 PM, the meals are given on the coming Sunday. If you give it on Saturday, the meals are given on the Sunday after.'),
('/kaffarah-terms/ + /kaffarah/ terms box, "Set day"','Orders received up to 11:59 pm (IST) on Friday are planned for the coming Sunday. Orders received on Saturday are planned for the following Sunday.','If you give your kaffarah up to 11:59 pm (IST) on Friday, the meals are planned for the coming Sunday. If you give it on Saturday, they are planned for the following Sunday.'),
('Terms, "Confirmation"','When the meals for your order have been given, we send you a mail with the date.','When the meals for your kaffarah have been given, we send you a mail with the date.'),
('Terms, point 2','What this donation is. A Kaffarah (Qasam) donation pays for cooked meals given as the kaffarah of a broken oath.','What this kaffarah is. A Kaffarah (Qasam) pays for cooked meals given as the kaffarah of a broken oath.'),
('Form: note box ka namuna','For example: a question, or a request about your order','For example: a question, or a request about your kaffarah'),
('Form: upar ki line','... every confirmed donation gets a receipt by email.','... every confirmed kaffarah gets a receipt by email.'),
('Form: step 2','We use your details only for your donation receipt and updates.','We use your details only for your kaffarah receipt and updates.'),
('Form: aakhri step','Confirm Your Donation / Confirm Donation / Preparing your donation...','Confirm Your Kaffarah / Confirm My Kaffarah / Preparing your kaffarah...'),
('Form: UPI ke neeche','Our team will confirm your donation and email your receipt. Your donation stays pending until our team verifies the payment.','Our team will confirm your kaffarah and email your receipt. Your kaffarah stays pending until our team verifies the payment.'),
('Thank-you page','Thank you for your donation! / Donation number:','Thank you. We have received your kaffarah request. / Kaffarah number:'),
('Mail 1 (request mili): subject','Thank you for your donation #N','We have received your kaffarah request #N'),
('Mail 1: andar','Thank you! We have received your donation request. / Here are your donation details:','Thank you! We have received your kaffarah request. / Here are your kaffarah details:'),
('Mail 2 (payment pakki): subject','Payment received — your donation #N is confirmed','Payment received: your kaffarah #N is confirmed'),
('Mail 2: andar','Your donation #N is confirmed. / Thank you for your generous donation.','Your kaffarah #N is confirmed. / May Allah accept it from you.'),
('Sab kaffarah mail: heading aur table','Thank you for your donation / Donation #N','Your kaffarah / Kaffarah #N'),
('Baaki mail (note, cancel, details)','An update on your donation #N / Your donation #N has been cancelled / Details of your donation #N','An update on your kaffarah #N / Your kaffarah #N has been cancelled / Details of your kaffarah #N'),
('"Ada ho gaya" mail, Hinglish','Aapka kaffarah (order #N) ...','Aapka kaffarah (reference number N) ...'),
('"Ada ho gaya" mail, English','Your kaffarah (donation #N) was given on ...','Your kaffarah (reference number N) was given on ...')]
def sc(a): return round(sum(a)*1.25,1)
