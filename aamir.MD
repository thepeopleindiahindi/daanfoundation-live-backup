---
name: aamir
description: Complete video production system - set up the project, write scripts, direct and plan shoots, edit, subtitle, voice-over, music, noise removal, thumbnails and captions, export, publish and measure Reels, Shorts, Facebook and YouTube videos with Claude Code and free tools. Use for ANY video work - a script, hook, storyboard, shot list, shoot plan, cutting, cropping, reframing, text, subtitles, logo, music, voice-over, colour, export, caption, posting or review - and when somebody asks to set up this video project on a new computer. Load it BEFORE starting.
---

# aamir: the complete video production handover

This one file holds the whole system: the setup, the tools with their code, the rules, the reasons behind them, the mistakes already made, and the templates. It was built from the real working project of an Indian NGO (Daan Foundation), as it stood on 27 December 2026, so that another person can run the same system for their own videos.

**It has two readers.**

- **You, the team member.** Read Parts 1 to 3 once, do the setup, then use the rest as reference.
- **Claude, in your project.** Once installed as a skill, Claude reads this file before every video task and follows it.

Examples marked **(Daan)** belong to that NGO. Replace them with your own brand. Everything else works for any project.

## Contents

| Part | What is in it |
|---|---|
| 1 | The idea: how this system works and what we believe |
| 2 | Setup from zero, step by step |
| 3 | How to work with Claude every day |
| 4 | The production process, from idea to published video |
| 5 | Script writing |
| 6 | Direction and shooting |
| 7 | Editing rules: cuts, pace, transitions, framing, cropping |
| 8 | Text, subtitles, logo, icons and the closing appeal |
| 9 | Sound: cleaning, levels, music, voice-over |
| 10 | Colour and picture |
| 11 | Recipes: the exact commands for each kind of video |
| 12 | Export settings and technical checks |
| 13 | Captions, titles, hashtags, publishing |
| 14 | Measuring and improving |
| 15 | Safety, law, consent and dignity |
| 16 | Animated and AI-generated story videos |
| 17 | Mistakes we made and what they taught us |
| 18 | Checklists |
| 19 | Templates to copy |
| 20 | Sources: books, research, standards, tools |
| Appendix A | The code of every tool |
| Appendix B | What to ask the previous owner for |

### How strong is each rule?

Every important rule carries a mark, so you know when you may break it.

| Mark | Meaning |
|---|---|
| **[Standard]** | A written rule or guidance of a company or body (YouTube, Netflix, BBC, EBU, ITU, ASCI) |
| **[Book]** | Advice from a professional textbook |
| **[Research]** | The result of a study. Useful, but it does not have to hold for every video |
| **[Practice]** | Common editing sense, or something we learned ourselves. No direct proof |
| **[Owner]** | A decision of the project owner. In your project, your own decision replaces it |

**When two rules clash, this order wins:** safety and law → the owner's clear instruction → the platform's or client's standard → Book → Research → Practice. If the owner's instruction breaks a rule, Claude says so in one line and then does what the owner asked.

---

# Part 1. The idea

## 1.1 What the system is

There is no editing program with a timeline here. You talk to **Claude Code**. Claude reads the rules in this file, looks at your footage as still frames, writes the script or the edit plan, and runs free command-line tools (mainly FFmpeg) that cut, colour, subtitle and mix the video. You watch the result and give feedback in plain words. Claude turns lasting feedback into a rule, so the same mistake should not come back.

```
You: idea, footage, taste, final yes
  |
Claude Code: planning, script, commands, checks
  |
Rules (this file) + Memory files (CLAUDE.md, TODO.md, WORK-LOG.md)
  |
Tools: FFmpeg | Whisper | Kokoro / Chatterbox | DeepFilterNet | Python + Pillow
  |
Hub folder: only finished videos with their captions
```

If you prefer DaVinci Resolve or Premiere, everything about scripts, direction, sound levels, subtitles, captions and checks still applies. Only the commands change.

## 1.2 What we believe

1. **The viewer decides in the first seconds.** Show the real thing first: the action, the person, the question. Logo and greetings come later.
2. **One video, one message, one request.** A video that asks people to follow, share, donate and comment gets none of them.
3. **Truth beats drama.** No invented stories, numbers, urgency or quotes. If a fact is not certain, write `[check]` next to it and find out before publishing.
4. **Dignity over pity.** Show hands, work, food, preparation and hope. Never show crying, torn clothes or helplessness to raise money.
5. **Good editing is invisible.** An effect must mean something. The default is a straight cut.
6. **Sound is half the video.** Viewers forgive an average picture sooner than unclear speech. Music never fights the voice.
7. **Assume the sound is off.** The message must also work with subtitles and pictures only.
8. **The original file is sacred.** Never edit, overwrite or delete footage. Every result is a new file.
9. **No copyright risk, ever.** If the licence is unclear, the track, photo or voice is not used.
10. **Check with your eyes, not with hope.** A command that finished without an error has not proved that the video is right. Look at frames, measure the sound, read the subtitles.
11. **Feedback becomes a rule.** When the owner points out a fault, write it into the skill the same day.
12. **Write everything down.** A new conversation knows only what is in the files. What is not written is lost.
13. **Finished work lives in one place.** A video nobody can find is useless. Only the hub folder counts as delivered.
14. **Say honestly what is weak.** Report what was not checked or did not work. Small samples are hints, not proof.

---

# Part 2. Setup from zero

Our machine was an ordinary laptop: Windows 11, Intel i5-1145G7, 16 GB RAM, no separate graphics card. Everything here ran on it. The slow part is the Hindi computer voice.

## 2.1 What you need

| Item | Version we used | Needed for | Must have? |
|---|---|---|---|
| Claude Code (terminal, desktop app or VS Code extension) | 2.1.200 | everything | Yes |
| Git for Windows (gives Git Bash) | 2.54 | running the commands | Yes on Windows |
| Python | 3.12.10 | the tools | Yes |
| Node.js | 24.17 | ffmpeg-skill | Recommended |
| FFmpeg + FFprobe | 9.1 essentials | all video and audio work | Yes |
| faster-whisper | 1.2.1, model large-v3-turbo | speech to text, subtitle timing | Yes for talking videos |
| DeepFilterNet (`deep-filter.exe`) | 0.5.6 | noise removal | Yes for talking videos |
| Kokoro (`kokoro-onnx`) | 0.7.0 | computer voice, good in English | Optional |
| Chatterbox Hindi (`chatterbox-tts`) | 0.1.7, torch 2.6.0 | computer voice in Hindi | Optional |
| Pillow, NumPy, OpenCV | 12.3.0, 1.26.4, 5.0.0.93 (headless) | icons, cards, photo repair | Pillow and NumPy yes |
| Fonts: Nirmala UI, Segoe UI | part of Windows | Hindi and English text | Yes; on Mac use another Devanagari font |

**Disk space:** the core tools need under 1 GB. Whisper adds about 1.9 GB (model 1.6 GB, environment 0.3 GB). Chatterbox adds about 5.2 GB (model 3.0 GB, environment 2.2 GB). Keep 15 to 20 GB free besides your footage.

**Mac or Linux:** the method is the same, but use the FFmpeg and DeepFilterNet builds for your system. The scripts look for `ffmpeg.exe`, so change that name, and environment paths are `bin/python` rather than `Scripts/python.exe`. We have tested only Windows.

## 2.2 The folders

Create one main folder. This guide uses `D:/Video-Project`.

```
Video-Project/
  CLAUDE.md            short standing orders; Claude loads this in every conversation
  TODO.md              what is still open, and the next cleaning date
  WORK-LOG.md          what was done, what was decided, what was learned (newest on top)
  00_SOURCES.md        web link of everything you downloaded
  .claude/skills/
      aamir/SKILL.md           this file
      ffmpeg-skill/SKILL.md    the helper for quick edits
  00_Originals/        your footage and photos; never changed
  01_Books/            books on editing and production
  02_Research/         studies
  03_Standards/        official rules of platforms and broadcasters
  04_Music/            tracks by mood, library.json, README, License-Proof/
  05_Tools/
      add_music.py  make_voice.py  make_voice_hindi.py  transcribe.py
      ffmpeg/  denoise/  icons/  long-video-builder/  reel-builder/
      voice/  (asrenv, cbenv, pylib, models)
  06_Output/           samples and unfinished versions
  Social-Media-Hub/    ONLY finished videos that may be published
      README.md        table: date, video, folder, where to post, length, posted?
      Social-Media/    Facebook and Instagram together
      YouTube/
```

Why Facebook and Instagram share a folder: both are uploaded together through Meta, so two copies only cause confusion. **[Owner]**

## 2.3 The quick way: let Claude do the setup

1. Install Claude Code, Git, Python 3.12 and Node.js. On Windows, tick "Add Python to PATH".
2. Create the folder `D:/Video-Project` and put this file in it.
3. Open the folder in Claude Code and send this message:

```
Read aamir.MD completely. Then set up this video project in this folder,
following Part 2. Create the folders and starter files, extract the tools from
Appendix A, and install the core tools first (FFmpeg, faster-whisper,
DeepFilterNet, Pillow). Ask me before you download the large voice models.
Test every tool on a short sample and tell me what works and what does not.
```

Sections 2.4 to 2.10 are the same work by hand, and what Claude follows. **Run the commands in Git Bash**, from the main folder.

## 2.4 Install the skill and extract the tools

```bash
cd /d/Video-Project
mkdir -p .claude/skills/aamir 00_Originals 01_Books 02_Research 03_Standards \
  04_Music/License-Proof 05_Tools/{ffmpeg,denoise,icons,voice,long-video-builder,reel-builder} \
  06_Output Social-Media-Hub/{Social-Media,YouTube}
cp aamir.MD .claude/skills/aamir/SKILL.md
```

The name matters: Claude Code finds a skill as `SKILL.md` inside a folder that carries the skill's name. Start a new conversation afterwards. You can call it with `/aamir`; Claude also loads it by itself when the task is about video.

To write every tool from Appendix A into its place, save this as `extract.py` in the main folder and run `python extract.py`. It does not overwrite files that already exist.

```python
import re
from pathlib import Path
text = Path("aamir.MD").read_text(encoding="utf-8")
for name, code in re.findall(r"<!-- file: (\S+) -->\n```\w*\n(.*?)\n```", text, re.S):
    p = Path(name)
    if p.exists():
        print("kept, already there:", p); continue
    p.parent.mkdir(parents=True, exist_ok=True)
    p.write_text(code + "\n", encoding="utf-8", newline="\n")
    print("written:", p)
```

**A tip on size:** this file is long, and Claude reads all of it each time the skill loads. Once your tools are extracted and working, move Appendix A from `SKILL.md` into a second file, `.claude/skills/aamir/code.md`, and leave one line saying where it is. The rules stay; every conversation gets lighter.

## 2.5 FFmpeg

```bash
mkdir -p /d/tmp-ff && cd /d/tmp-ff
curl -L --fail --retry 5 -o ff.zip https://github.com/GyanD/codexffmpeg/releases/download/9.1/ffmpeg-9.1-essentials_build.zip
echo "b9bbbb3acece000cbeec994f856649354e52c773807841e78908374b24d658fd *ff.zip" | sha256sum -c -
unzip -q ff.zip -d x
cp x/*/bin/ffmpeg.exe x/*/bin/ffprobe.exe x/*/LICENSE* /d/Video-Project/05_Tools/ffmpeg/
```

`sha256sum` must answer `ff.zip: OK`. If it does not, delete the file and download it again. Our first download from another address was damaged, and this check found it.

To use FFmpeg in a Git Bash window: `export PATH="/d/Video-Project/05_Tools/ffmpeg:$PATH"`

## 2.6 Python packages, ffmpeg-skill, noise removal, icons

```bash
cd /d/Video-Project
python -m pip install pillow numpy opencv-python-headless

# ffmpeg-skill: quick edits in one command (MIT licence)
cd 05_Tools && npm install --prefix . --ignore-scripts --save-exact ffmpeg-skill@5.5.1 && cd ..

# DeepFilterNet: removes fan, hiss, rustle (MIT / Apache 2.0)
curl -L --fail -o 05_Tools/denoise/deep-filter.exe https://github.com/Rikorose/DeepFilterNet/releases/download/v0.5.6/deep-filter-0.5.6-x86_64-pc-windows-msvc.exe
05_Tools/denoise/deep-filter.exe --version
```

- Copy the `SKILL.md` of ffmpeg-skill from <https://github.com/kajisho5/ffmpeg-skill> (folder `skills/ffmpeg-skill`) to `.claude/skills/ffmpeg-skill/SKILL.md`. Add one line at its top: "In this project the rules of the `aamir` skill come first."
- `--ignore-scripts` stops a package from running its own install code. Before installing any skill or tool from the internet, let Claude read its code, licence and network use.
- **Icons:** save the like, heart and bell pictures (3D style PNG) from Microsoft's Fluent Emoji, <https://github.com/microsoft/fluentui-emoji> (MIT), as `05_Tools/icons/like.png`, `heart.png`, `bell.png`. For example, the bell is `assets/Bell/3D/bell_3d.png`. Keep the licence file next to them.

## 2.7 Speech to text (Whisper)

```bash
cd /d/Video-Project/05_Tools/voice
python -m venv asrenv
./asrenv/Scripts/python.exe -m pip install --timeout 120 --retries 10 faster-whisper
```

The model (1.6 GB) downloads itself on the first run into `voice/hf`. After that it works offline. Our later runs set `HF_HUB_OFFLINE=1`.

## 2.8 Computer voices (optional)

**Kokoro**, Apache 2.0, small and quick, fine for English:

```bash
cd /d/Video-Project/05_Tools/voice
B=https://github.com/thewh1teagle/kokoro-onnx/releases/download/model-files-v1.0
curl -L --fail --retry 3 -o kokoro-v1.0.int8.onnx $B/kokoro-v1.0.int8.onnx
curl -L --fail --retry 3 -o voices-v1.0.bin $B/voices-v1.0.bin
python -m pip install --target pylib --only-binary :all: kokoro-onnx
```

**Chatterbox Hindi**, MIT, large and slow, with the best Hindi accent we found:

```bash
cd /d/Video-Project/05_Tools/voice
python -m venv cbenv
./cbenv/Scripts/python.exe -m pip install --timeout 120 --retries 10 chatterbox-tts
./cbenv/Scripts/python.exe -m pip install "setuptools<81"
mkdir -p chatterbox-hi && cd chatterbox-hi
H=https://huggingface.co/ResembleAI
get(){ curl -L --fail --retry 8 --retry-all-errors -C - -o "$1" "$2"; }
get t3_hi.safetensors       $H/Chatterbox-Multilingual-hi/resolve/main/t3_hi.safetensors
get s3gen_v3.safetensors    $H/Chatterbox-Multilingual-hi/resolve/main/s3gen_v3.safetensors
get grapheme_mtl_merged_expanded_v1.json $H/Chatterbox-Multilingual-hi/resolve/main/grapheme_mtl_merged_expanded_v1.json
get ve.safetensors          $H/chatterbox/resolve/main/ve.safetensors
get conds.pt                $H/chatterbox/resolve/main/conds.pt
get Cangjie5_TC.json        $H/chatterbox/resolve/main/Cangjie5_TC.json
```

- `setuptools<81` is not optional. With a newer version the watermark part of Chatterbox did not load.
- **Why separate environments:** Chatterbox needs an old NumPy (1.26), Whisper and Kokoro installed a new one (2.5). In one environment they break each other. Never merge them.
- If your C: drive is small, set `TMPDIR`, `TEMP`, `TMP` and `PIP_CACHE_DIR` to a folder on the big drive before installing.

## 2.9 The three memory files

**`CLAUDE.md`** is read automatically in every conversation, so keep it short. Starter version:

```markdown
# Video project

**Required:** before any video work (script, edit, crop, text, subtitles, logo,
sound, export, review) read .claude/skills/aamir/SKILL.md and follow it.

- Speak to the user in <language>, in simple words.
- Never change an original file; write every result to a new file.
- At the end of each job run the checklist in Part 18 and report the result.
- Before starting, read TODO.md. After every job, add an entry to WORK-LOG.md,
  and put every improvement you notice into TODO.md at once.
- Finished videos go into Social-Media-Hub/ with a .txt caption of the same name;
  fill in the table in its README.md. Samples stay in 06_Output/. In your answer
  give the path in the hub.
- When the user states a lasting preference (logo place, font, colour, style),
  add it to the skill the same day.
- Weekly cleaning: when the date in TODO.md has come, do the user's work first, then
  delete only unfinished or duplicate files that Claude itself made. Never delete
  originals, the hub, music, licences, tools or .md files. Ask about anything
  doubtful. Compare duplicates before deleting. Log it and move the date 7 days on.

## Brand
- Name: ... | Website: ... | Instagram: @... | Facebook: ... | YouTube: ...
- Logo file: ... | Colours: ... | Font: ... | Tagline: ...
- Never say: ...
```

**`TODO.md`:** "Next cleaning: DATE", then open points with `- [ ]`, then a "Done" list with dates.

**`WORK-LOG.md`:** newest day on top. For each job: what was made, which file, what was decided, what the owner said, what was learned.

## 2.10 Test the installation

Do not start real work until each line has passed on a clip of 10 to 20 seconds.

| Test | Passed when |
|---|---|
| `ffmpeg -version` | shows 9.1 |
| Speech to text on a talking clip | the text roughly matches what is said, with times |
| Noise removal on the same clip | a new WAV; the voice is still natural |
| `add_music.py` in `voice` mode | prints about -14 LUFS and a peak below -1; the speech is clearly in front |
| `make_voice.py` with one English line | a WAV you can understand |
| A Hindi title burned into the picture | letters joined correctly, no empty boxes |

## 2.11 Permissions and safety of the computer

- Leave Claude Code's permission questions on at first, and allow harmless commands one by one. Switching all questions off is fast, but then a wrong command runs without anyone looking.
- Passwords, tokens and API keys never go into chat, into these files or into Git.
- Keep a second copy of originals and hub on another drive or in the cloud. This system is not a backup.

---

# Part 3. Working with Claude every day

## 3.1 Give a brief, not a wish

Weak: "Make a nice reel."

Strong:

```
Make a 20-second reel for Instagram and Facebook from 00_Originals/kit.mov.
Purpose: people should follow us. Audience: families in India, on the phone.
Message: one bag feeds one family. Mood: hopeful, energetic.
Text in Hindi, no price, no phone number. Music without credit.
Show me the plan first.
```

Claude should not ask what it can find out from the file. For whatever is missing it takes the defaults in Part 4 and tells you which ones.

## 3.2 Habits that worked

- **One conversation per kind of work.** We keep video, website and social posting apart. Mixing them mixes the rules.
- **Thinking and doing can be split.** For big projects one window decides, writes the orders and checks the reports; another carries them out. Every order for another window is written out in full in one copy box, because that window knows nothing about this conversation.
- **Plan first, then edit**, when the job is large or hard to undo.
- **Give feedback with a time:** "at 0:42 the card covers the face", not "the card is bad".
- **Say whether feedback is for this video or for ever.** "Remember this" means a rule in the skill.
- **Ask for frames.** "Show me one picture with a frame from every shot" saves many full viewings.
- **Voice typing is fine**, but names and numbers come out wrong. Check them.
- **Long jobs run in the background.** Rendering, transcribing and Hindi voices take minutes. Do other work meanwhile.
- **When a conversation gets long,** open a new one. If the files are up to date, nothing is lost.

## 3.3 Rules for Claude in this project

1. Read this skill, `TODO.md` and the newest part of `WORK-LOG.md` before starting.
2. Look at the footage before judging it: length, size, frame rate, sound, HDR or not, plus a contact sheet of frames.
3. Never invent a fact, number, name or quote. Mark open points `[check]`.
4. Never say "done" without having run the checks in Part 18. Name what failed or was skipped.
5. Work on copies. Never overwrite a finished file without telling the user.
6. Download only with a reason, from the official source, after reading the licence. Ask before large downloads.
7. Do not post, delete or spend money without a clear yes.
8. Finish by giving the full path of the finished file.

---

# Part 4. The production process

## 4.1 Twelve steps

| # | Step | Result |
|---|---|---|
| 1 | **Brief:** purpose, audience, platform, length, language, request | 6 lines |
| 2 | **Facts:** collect and check every claim | list with sources |
| 3 | **Hook:** write 5 to 10, choose one | first line and first picture |
| 4 | **Script** (Part 5) | three-column script or scene cards |
| 5 | **Shot list and storyboard** (Part 6) | list of shots, props, places |
| 6 | **Shoot,** with sound test and consent | footage in `00_Originals/` |
| 7 | **Review the footage:** contact sheet, transcript, list of good moments | edit plan |
| 8 | **Edit:** assembly → rough cut → fine cut → picture lock | silent or rough video |
| 9 | **Finish:** colour → sound → text, logo, subtitles | finished video |
| 10 | **Check** (Part 18), correct, check again | passed list |
| 11 | **Hub:** video + `.txt` caption + `.srt` + table | ready to publish |
| 12 | **Publish, answer comments, measure, write the lesson down** | better next video |

Colour and sound finishing come after picture lock; otherwise every later cut means doing them again. **[Book]**

## 4.2 Defaults by type of video [Practice]

| Type | Frame | Start with | Pace | On screen | Logo |
|---|---|---|---|---|---|
| Advertisement | 16:9 or 9:16 | product or person, brand within 5 s | fast | offer, request | start to end |
| Reel / Short | 9:16 | the most interesting moment | fast | one hook line, subtitles | small, away from buttons |
| Teaching | 16:9 | what you will learn | medium | key words, step numbers | small, corner |
| Interview / podcast | 16:9 | the strongest sentence | slow to medium | name, role | corner |
| News / information | 16:9 or 9:16 | the main fact | medium to fast | place, date, source | corner |
| Organisation profile | 16:9 | the problem people have | medium | figures, contact | start and end |
| Documentary / story | 16:9 | a question or conflict | changing | place, time, names | end only |

## 4.3 Lengths we use

| Format | Length |
|---|---|
| Photo reel or simple action reel | 15 to 20 s |
| Reel with a message | 20 to 30 s |
| Short version of a talk (Instagram) | 60 to 90 s |
| Full explanation (YouTube, Facebook) | 3 to 5 min |

**One shoot, many videos.** From one 5:07 recording we made a 4:39 YouTube version (16:9), a 4:39 Facebook version (9:16), a 75-second Instagram version and a 20-second reel. Plan this before the shoot.

## 4.4 The edit plan

```
Purpose:        Audience:        Platform/frame:        Length:
| Time | Picture (shot, crop) | Sound | Text/graphic | Transition | Reason |
Parts removed, and why:
```

---

# Part 5. Script writing

## 5.1 Write for the ear

1. One idea per sentence, under 15 words.
2. Speak to one person: "you", not "people should".
3. Use words people say. Hindi example: "फिर", not "तत्पश्चात".
4. Say numbers the way people say them: "about four in ten", not "38.6%".
5. Explain a hard word the first time, in the same breath.
6. Use pictures from daily life: kitchen, school result, rent, the last day of the month.
7. Keep English words people really use (video, stress, volunteer). Avoid both heavy Sanskrit Hindi and heavy Persian Urdu.
8. **Read it aloud twice.** Where you stumble, the sentence is wrong. If it sounds "written", rewrite it.
9. For a voice artist or computer voice, write Hindi in Devanagari with the dots (ज़, फ़, ख़) and numbers in words (अठारह, not 18).

## 5.2 How many words fit

| Length | Words at a calm 125 per minute |
|---|---|
| 20 s | about 30 for our Hindi computer voice, up to 40 for a person |
| 30 s | 60 |
| 60 s | 120 to 125 |
| 90 s | 180 to 190 |
| 3 min | 375 |

A natural Hindi speaker is often quoted at 130 to 140 words a minute. That is a marketplace figure, not research, so time your own speaker. Leave air for pauses.

## 5.3 The first five seconds

- **[Research]** In a study of about 90,000 short videos, the share of viewers who stayed past 5 seconds was closely linked to how much of the video was watched (0.926). That is a link, not proof of a cause.
- **[Standard]** Begin with the heart of the story. No long introduction and no logo animation first.
- **[Standard]** YouTube measures who is still there after 30 seconds. Title, thumbnail and first line must make the same promise, and the video must begin to keep it at once.

**The hook has three parts:** what is seen, what is heard, and 3 to 6 words on screen. All three point the same way.

| Hook type | Example | Good for |
|---|---|---|
| Question | इस थैले में क्या है? (What is in this bag?) | showing, unpacking |
| Unfinished thought | कुछ लोग माँग नहीं पाते... (Some people cannot ask...) | stories, appeals |
| Straight into the action | the lid of the pot opens, steam rises | work, craft, food |
| Contradiction | "We cooked for 100. The hardest part was not the food." | behind the scenes |
| Behind the scenes | खाना बनने से पहले (Before the food is cooked) | teams |
| Taking part | आप होते तो क्या रखते? (What would you put in?) | comments |
| Direct promise | "Three mistakes that ruin phone video" | teaching |

**Hooks we do not use:** "Hello friends, welcome to...", "You won't believe...", false urgency, or a promise the video does not keep. A hook must be true for the footage: "The queue was long today" only on a day when it was.

## 5.4 Structures

**A. The 20-second reel**

| Time | Job |
|---|---|
| 0-2 | hook: question + strongest picture |
| 2-14 | 5 to 7 quick pictures, each with 1 to 3 words |
| 14-16 | the sum: "18 useful things" |
| 16-20 | meaning + one request + address |

**B. The 60 to 90-second story**

| Time | Job |
|---|---|
| 0-5 | hook |
| 5-15 | the situation |
| 15-35 | the difficulty |
| 35-65 | what is done about it, shown step by step |
| 65-80 | what it means for a person |
| 80-90 | last line + one request |

**C. The 3 to 5-minute explanation.** This is the beat sheet of our real ration kit film **(Daan)**, a good pattern for any product or service:

1. What you will see today (10 s).
2. Who it is for, in human terms (15 s).
3. How we noticed the need: what we already did, and the gap that remained (30 s).
4. The decision to act (20 s).
5. The invitation to stand with us (10 s).
6. The thing itself, item by item: name, amount, one reason why it is there (2 to 3 min).
7. The sum: the full set on the table, total and purpose (20 s).
8. Thanks and quiet appeal (15 s).

**D. Eight-step story** for narrated films: Hook → Context → Conflict → Curiosity (raise a question) → Development (one new thing per layer) → Revelation → Climax (answer the question) → Resolution.

**E. Beginning, middle, end** for everything else: problem → obstacles and information → solution and request. **[Book]**

## 5.5 Keeping people watching [Practice]

- **Open loop:** raise a question early, answer it later. Every loop you open must be closed in the same video.
- **Change something every 20 to 30 seconds:** a new fact, place, tone, sound or question. In reels, every 2 to 4 seconds.
- **Reveal in layers:** first the simple answer, then "but it depends", then why.
- **Connect to the viewer's life:** "Perhaps you know such a family too."
- **Silence is a tool.** Stop the music for one or two seconds before the important sentence.
- Repeating a thing in other words is where people leave.

## 5.6 Endings

- Answer the opening question. Do not retell the whole story.
- The last line has fewer than 12 words and can be remembered.
- **One request only.** It should be seen and heard. **[Standard]**
- Ways to end: a direct answer, a thought, a return to the first picture, a new meaning, a lesson, an open question.
- No long thanks and no formal goodbye.

## 5.7 Three formats for writing it down

**1. Three-column script [Book]** for films and shoots:

| Time | Picture (shot, graphic) | Sound (speech, music, effect) |
|---|---|---|
| 0:00-0:03 | Close-up: hands open a bag. Text: इस थैले में क्या है? | Rustle of the bag, music starts |

**2. Scene card** for story films. If you cannot write the purpose in one sentence, delete the scene. The empty card is in Part 19.

**3. Voice file** for the computer voice. One line per sentence, `start second | sentence`:

```
0.1 | What's inside this bag?
2.2 | Cooking oil.
3.75 | Tea.
```

Each sentence must end before its picture ends.

**Delivery marks:** `[slow]` `[fast]` `[pause 1s]` `[stress: word]` `[smile]` `[serious]` `[music off]`.

## 5.8 Facts, names and stories

- Every figure has a source or is left out. Figures age: ask before reusing an old one.
- A made-up example person is shown as an example ("Imagine a family of four"), never as a true case.
- A real person's story only with their clear permission.
- What is only visible (name, number, chart) should also be spoken where possible, so that people who cannot see it can follow. Put this in the script before the shoot. **[Standard]**

---

# Part 6. Direction and shooting

## 6.1 Before the shoot

- [ ] Script read aloud and timed
- [ ] Shot list, with the most important shot first (light and people do not wait)
- [ ] Place checked for light, noise, background, sockets
- [ ] Props complete and checked: right amounts, right labels, no phone number or price that must not be seen
- [ ] Permission of everybody who can be recognised
- [ ] Battery, free storage, clean lens, flight mode on
- [ ] Final format decided: 16:9, 9:16 or both

## 6.2 Camera settings

| Setting | Choice | Why |
|---|---|---|
| Size | 4K if possible | a vertical cut from 4K needs no enlarging; from 1080p it is enlarged to about 178% |
| Direction | shoot vertical for reels; for both formats 4K wide, with the action in the middle | cropping cannot bring back what was not filmed |
| Frame rate | 25 or 30; 60 or 120 for slow motion | slowing down 30 looks unnatural **[Book]** |
| HDR | off, unless you know you need it | HDR phone footage looked washed out until converted (recipe 11.2) |
| Focus and exposure | lock them (long press on the phone screen) | stops "breathing" brightness |
| Digital zoom | never; go closer | keeps quality |
| Support | tripod, table or both elbows | shaky pieces are thrown away later |

## 6.3 Light

- Best cheap light: a large window to the side of the person, never behind them.
- With lamps: main light at about 45 degrees, soft; a weaker one on the other side; if possible one from behind to separate hair and shoulders from the background.
- One colour of light. Do not mix daylight with yellow bulbs.
- **Look at the edges of the picture for glare, lamps and stands before recording.** Our biggest criticism of the first long film was light glare and clutter at the edges.

## 6.4 Framing

- **Rule of thirds:** in an interview, the eyes sit on the upper line. **[Book]**
- **Headroom:** a little space above the head; neither a hole nor a cut-off head.
- **Looking room:** more space on the side the person looks or walks towards.
- **Do not cut at joints** (knee, elbow, hip). Go a little higher or lower.
- **Height:** eye level = equal; from above = small or weak; from below = powerful. For people receiving help, always eye level. **[Owner]**
- **Three layers:** something in front, the subject, something behind.
- **Leave spare room** around the subject so the editor can crop.
- **Meaning of sizes:** wide = where, close = who, over the shoulder = relationship.
- **180-degree rule:** in a conversation the camera stays on one side of the line between two people. To change sides, put a neutral shot in between.

## 6.5 The shots you always need

For every action, take these five and hold each one for 8 to 10 seconds, with 3 seconds of stillness before and after:

1. Wide: the place
2. Medium: person and action
3. Close: hands
4. Very close: detail (steam, grain, label)
5. Reaction or result

Also record: the empty place, the sign, 10 seconds of pure room sound, and one clean picture of the finished result for thumbnail and end card.

**Example shot list, "food reaches people" (Daan):** lid opens and steam rises → ladle lifts rice → hands fill a plate → plate moves from hand to hand → team washing pots → sign of the kitchen. Everything can be told with hands, so no recipient's face is needed.

## 6.6 Directing people

- Let them say it in their own words. Give points, not sentences to memorise.
- Ask a question whose answer is a story: "When did you first notice this?"
- Ask them to repeat the question in the answer, so it stands alone.
- Record each point twice. After a slip, pause for two seconds and repeat the whole sentence. That makes the cut easy.
- A little more energy and speed than in normal talk works better. **[Research, teaching videos]** An informal setting can work better than an expensive studio. **[Research, teaching videos]**
- When showing things: lift the object, hold it still next to the face for two seconds, say its name, say the amount, say why. The object, not the sentence, decides when the label appears.
- **Say the right number.** We had to cut a spoken weight because it had changed. Read the current figures before recording.
- Brand name spoken by the person on screen works better than by a voice-over. **[Standard]**

## 6.7 Sound on location

- Distance decides. A cheap clip-on microphone near the mouth beats an expensive one far away.
- Microphone 10 to 15 cm from the mouth for voice recording; peaks between -12 and -6 dB; WAV 48 kHz.
- Turn off fan, cooler, fridge and notifications. Curtains, mattresses and books reduce echo.
- A dynamic microphone picks up less room noise than a condenser.
- Listen to a 10-second test with headphones before the real take.
- Horn, child or pressure cooker during a sentence: repeat the sentence. Software cannot safely remove another voice on top of speech.

---

# Part 7. Editing

## 7.1 What stays

- Every shot brings new information: who, what, when, where, how. What does not move the story goes, however beautiful or costly. **[Book]**
- Cut false starts, long silences, repeats, wrong facts, shaky and flashing pieces.
- In interviews do not cut every breath. Leave small gaps so that speech stays natural. **[Book]**
- Cover jump cuts with B-roll, or with a clear change of size (about 112% zoom, as we did).
- Remove distracting music and busy backgrounds from teaching videos. **[Research]**

## 7.2 Cuts

- **Cut on movement.** The movement that continues *after* the cut matters more. Let the sound run across the cut. **[Research]**
- Cut where attention moves anyway: a look, a gesture, a sound, a new speaker. **[Research]**
- **J-cut:** the next sound comes before its picture. **L-cut:** the picture changes first and the old sound continues, good for reactions. **[Book]**
- **Match cut:** two shots with similar shape or movement join smoothly. **[Research]**
- At every audio cut use a very short fade (we use 12 ms), so there is no click.
- In a music reel, put the cuts on the beat: one beat = 60 / BPM seconds. Our 115 BPM reel used 3 or 4 beats per shot (1.6 to 2.1 s).

## 7.3 Pace

- Never the same speed throughout. Films often have longer shots at the start and shorter ones at the climax. **[Research]**
- In an ad, show more than two shots in the first five seconds. **[Standard]**
- Slow down where something must be understood. Constant fast cutting tires people. **[Practice]**

## 7.4 Transitions and effects

**The default is the straight cut.** An effect must carry a meaning.

| Situation | Use |
|---|---|
| Same scene or conversation | straight cut, J- or L-cut |
| Related scenes, gentle change | dissolve, short fade, blur **[Research]** |
| Big change with energetic music | a more dynamic transition **[Research]** |
| Time passes, chapter ends | fade or dissolve |
| Important words | 2 to 3 words, change of colour or contrast **[Research]** |
| Figures, process, comparison | graphic or animation |

- Two or three kinds of transition per video at most, all of one family.
- No effects on emotional or serious moments, and not on every cut.
- A dissolve needs spare footage at both ends, otherwise the picture freezes. **[Book]**

## 7.5 Cropping and reframing

- Do not enlarge more than 115 to 120%. **[Book]** For 1080p that means keeping at least 1600×900.
- The crop follows the subject and is decided **for each shot separately**. **[Research]** It must not shake or jump.
- **Do not crop** when two people, a whole product, a chart or text would be cut. Then use a blurred background, a coloured band above and below, or a split picture.

### Clean frame: required in every video, also 16:9 to 16:9 [Owner]

1. **Before editing, look at all four edges and corners** in many frames: glare, lamp, cable, stand, wall, curtain edge, empty space, strangers, clutter.
2. **Cut away what is not needed.** A close frame around person and object, up to 120%, set per shot.
3. If the crop would cut a head, hand or object, crop only as far as is safe. Darken remaining glare, darken the edges slightly, or cover an empty corner with logo or label.
4. Afterwards check headroom and thirds again. Put before and after side by side.
5. If something still cannot be removed, tell the owner and note it for the next shoot.

## 7.6 Safe areas

| Frame | What | Distance from the edge |
|---|---|---|
| 1920×1080 | text and logo (5%) **[Standard]** | 96 px left/right, 54 px top/bottom |
| 1920×1080 | important action (3.5%) **[Standard]** | 67 px / 38 px |
| 1080×1920 | subtitles: middle 90% × 75% **[Standard, BBC]** | 54 px / 240 px |

The BBC figure does not know the buttons of Reels, Shorts and TikTok. **Keep the lower 35% and the right edge free of anything important on Facebook and Instagram.** We learned it the hard way: the app's name and caption covered our labels, the button and the website address. Pixel figures on the web contradict each other, so look at the preview in the app.

**A layout that solved it for 9:16 talking videos:** a coloured band on top with logo and title, a square 1080×1080 picture in the middle (from y = 345), item labels in the band directly above the picture, subtitles directly below it. No label can cover the face.

One weak point remains: in that layout our subtitles start at y = 1444, which is inside the lower 35%. They stayed readable for us, but check the app preview, or make the picture smaller and move everything up.

---

# Part 8. Text, subtitles, logo, icons, appeal

## 8.1 Text on the picture

- At most 6 to 8 words at a time; long enough on screen to be read twice.
- One or two fonts. The most important word differs by colour, size or weight. **[Book]**
- Strong contrast, readable on a small phone. **[Standard]**
- Text and voice support each other and do not say two different things at once.
- For Hindi we use **Nirmala UI Bold**, white with a dark outline, or dark on a coloured band.
- Sizes that worked in 1080×1920: hook 104 to 124, talk subtitles 68, story subtitles 84, website 56 to 60.

## 8.2 Subtitles: always

| | 16:9 | 9:16 |
|---|---|---|
| Characters per line | up to 42 **[Netflix, Hindi]** | about 25 **[BBC]** |
| Lines | up to 2 | up to 3 |
| Place | bottom, centre | lower third, slightly raised; see 7.6 |

- Reading speed for Hindi: up to 22 characters per second for adults, 18 for children. **[Standard, Netflix]**
- Shown at least 5/6 of a second and at most 7 seconds. **[Standard]** Teaching videos: at least 2 seconds.
- Change the subtitle together with the shot where possible.
- Never over a face, mouth, name or graphic. If it would be, move it up.
- Break lines after punctuation or before "and/but". Never split a first name and surname.
- Hindi: white, no italics; numbers one to ten in words, from 11 in digits; two speakers = each line starts with `-`. **[Standard, Netflix]**
- **Whisper makes mistakes in Hindi.** It gives you the timing and a first draft; every line must be corrected by meaning. Give it names and special words with `--prompt`.
- Also save an `.srt` file. YouTube accepts it as a separate track.

## 8.3 Labels for things that are shown

- One label per object: name, amount, running number ("8/18").
- Time it to the object **seen in the hand**, not to the spoken word.
- After rendering, look at a frame of **every** label. In our first version labels covered the speaker's face.
- Weights that vary in reality get a note. **(Daan:** "वज़न ±2% तक कम या ज़्यादा हो सकता है")

## 8.4 Logo

- The brand is visible within the first five seconds, by logo, product, clothing or sign. **[Standard, for ads]**
- Transparent PNG. 16:9: top right, 5 to 10% of the width. 9:16: top left, away from the buttons. Same place throughout.
- Never on a face, subtitle or important object. Never change its shape or colours. A dark logo on a dark picture gets a white plate.
- A gently moving logo was noticed more than a still one in a study with 24 people. **[Research, small]**
- YouTube's own channel watermark: square, at least 150×150 px, under 1 MB. **[Standard]**
- Remove another person's watermark only if you hold the rights to the footage.

## 8.5 Like, follow, subscribe [Owner]

| Platform | Icons |
|---|---|
| YouTube | Like + Subscribe + bell |
| Facebook / Instagram | Like + Follow + Share (there is no bell) |

- Once in the middle for about 4 seconds, at the moment when support is mentioned; then large on the end card.
- Never over face, subtitles or objects. `icons.py` in Appendix A draws both rows.

## 8.6 The closing appeal and end card

- Two calm sentences of feeling, then one request, then logo, website, account name.
- The feeling is respect and hope. Not pity, guilt or invented urgency.
- Computer-voice videos: spoken **and** written. A real person's video: written only. Never mix a computer voice into a real person's speech. **[Owner]**
- Reels up to 30 s: appeal and end card together 4 to 5 s. Long videos: 10 to 12 s.

Example **(Daan)**: "कुछ लोग माँग नहीं पाते, बस इंतज़ार करते हैं। आपका साथ उनके घर तक उम्मीद पहुँचा सकता है।" (Some people cannot ask, they only wait. Your support can carry hope to their home.)

---

# Part 9. Sound

**Order:** take the sound out → remove noise → cut → even out the speech → add music → limit → measure.

## 9.1 Remove noise

```bash
export PATH="/d/Video-Project/05_Tools/ffmpeg:$PATH"
ffmpeg -v error -y -i original.mov -map 0:a:0 -ac 1 -ar 48000 -c:a pcm_s16le o.wav
05_Tools/denoise/deep-filter.exe -D -o dn o.wav        # result: dn/o.wav
```

- It needs a 48 kHz WAV. `-D` removes the delay that would shift the sound against the picture.
- Good against fan, hiss, hum and rustling bags. A second person speaking over the first is not reliably removed. Horns and children's voices we have not tested on a real clip.
- Then transcribe the cleaned sound and compare it, so you know no words were lost.

## 9.2 Even out the speech

```bash
ffmpeg -v error -y -i voice.wav -af "highpass=f=80,volume=16dB,acompressor=threshold=-22dB:ratio=2.5:attack=8:release=160:makeup=1.5,alimiter=limit=0.85:level=false" voice_v2.wav
```

The `16dB` was right for our quiet recording. Measure yours first (`ffmpeg -i voice.wav -af ebur128 -f null -`) and choose the volume accordingly.

## 9.3 Levels

| Where | Loudness | Highest true peak |
|---|---|---|
| **YouTube, Facebook, Instagram: our target** | -14 LUFS **[Practice; no official figure in our collection]** | -1 dBTP |
| Podcast / spoken story | -16 LUFS | -1 dBTP |
| Netflix | -27 LKFS ±2 (dialogue) | -2 dB |
| TV in Europe | -23 LUFS | -1 dBTP |

`add_music.py` limits at -1.5, because making the AAC file raises peaks a little.

| Part of the mix | Level against the voice |
|---|---|
| Music under speech | about 10 dB lower, and pushed down further while somebody speaks (our tool); 18 to 22 dB lower for calm stories |
| Music without speech | equal, or 3 to 6 dB lower |
| Single effect (whoosh, hit) | 6 to 10 dB lower |
| Atmosphere (night, rain, kitchen) | 25 to 30 dB lower |

FFmpeg's automatic `loudnorm` in one pass raised the music in the gaps between sentences. That is why the tool uses fixed gain, a compressor controlled by the voice, and a limiter.

## 9.4 Music

**Which mood?**

| Folder | Mood | Use for |
|---|---|---|
| 0_No-Credit | first choice, all moods | everything |
| 1_Help-Is-Happening | light, friendly | cooking, packing, handing over |
| 2_Hope | rising, warm | results, plans |
| 3_Touching | quiet piano, strings | a family's story, under speech |
| 4_Energy | rhythm, motivating | teams, "join us" |
| 5_Calm | flute, harp, simple | information, serious subjects |

No sad music meant to squeeze out pity. **[Owner]** Music does not always help: one study found no gain in engagement for data videos, and more intense feelings without music. **[Research]** Try silence in serious places.

**The licence decides first [Owner]:**

1. Free, commercial use allowed on YouTube, Facebook **and** Instagram, no credit needed.
2. If nothing fits: CC BY, with the credit line in the caption of **every** post.
3. Not used: unclear licence, NC (non-commercial), film songs, other people's recordings.

| Source | Credit | Note |
|---|---|---|
| Mixkit, <https://mixkit.co/free-stock-music/> | no | online use yes, TV and radio no; no mass downloading by script |
| Incompetech (Kevin MacLeod), <https://incompetech.com> | **yes**, CC BY 4.0 | well sorted by mood |
| YouTube Audio Library (inside YouTube Studio) | depends on the track | lowest risk on YouTube |
| Meta Sound Collection | no | use only on Facebook and Instagram |
| Pixabay Music | no | some tracks still get automatic claims; keep the proof |
| Freesound | depends on the file | CC0 or CC BY only |
| BBC Sound Effects | - | free licence is not commercial: do not use |

"Royalty-free" does not mean "free of conditions". For every track, note title, artist, source link, licence, credit line, date and best starting second in `04_Music/library.json`, and keep a copy of the licence page in `License-Proof/`. If a claim comes, that is your evidence. A claim usually affects one video; a copyright strike affects the whole channel.

One entry of `library.json` (the file is a list of these):

```json
[
 {
  "title": "Hope and Kindness",
  "file": "04_Music/0_No-Credit/Hope-and-Kindness_Diego-Nava.mp3",
  "category": "0_No-Credit",
  "artist": "Diego Nava",
  "source": "https://assets.mixkit.co/music/534/534.mp3",
  "license": "Mixkit Stock Music Free License https://mixkit.co/license/",
  "credit": "",
  "downloaded": "2026-12-27",
  "suggested_start": 1
 }
]
```

Tracks we used and liked: *Hope and Kindness* (Diego Nava), *Happy Home* and *Reaching Out* (Michael Ramir C.), *Dreaming Big* (Ahjay Stelino), all Mixkit; *Somewhere Sunny ver 2* and *Eternal Hope* (start at second 82), Kevin MacLeod.

**Adding it:**

```bash
python 05_Tools/add_music.py VIDEO.mp4 TRACK.mp3 --mode voice   --start 1   # somebody speaks
python 05_Tools/add_music.py VIDEO.mp4 TRACK.mp3 --mode ambient             # real work sounds stay, quietly
python 05_Tools/add_music.py VIDEO.mp4 TRACK.mp3 --mode replace             # music only
```

It makes a new file, prints loudness and peak, and prints the credit line if one is needed.

**A long video needs more than one track.** We joined three with 3-second crossfades, each matched in volume:

```bash
N="aresample=48000,aformat=channel_layouts=stereo"
ffmpeg -v error -y -i A.mp3 -ss 1 -i B.mp3 -ss 14 -i C.mp3 -filter_complex \
"[0]atrim=0:99,volume=-10.1dB,$N[a];[1]atrim=0:105,volume=-8.2dB,$N[b];[2]atrim=0:90,volume=-7.7dB,$N[c];[a][b]acrossfade=d=3[x];[x][c]acrossfade=d=3[o]" -map "[o]" bed_full.wav
```

## 9.5 Voice-over

**Order of preference:** your own or a team member's recorded voice → computer voice. Make separate Hindi and English versions. **[Owner]**

| Voice | Our verdict |
|---|---|
| Kokoro English (`en-female`, `en-male`) | good, usable |
| Kokoro Hindi | rejected by the owner; not for finished videos |
| Chatterbox Hindi | best accent, but sometimes says nonsense; needs the method below |
| Piper Hindi (pratham, priyamvada) | licence is non-commercial; do not use |

```bash
python 05_Tools/make_voice.py script.txt voice.wav --voice en-female
05_Tools/voice/cbenv/Scripts/python.exe 05_Tools/make_voice_hindi.py script.txt voice.wav --length 20
python 05_Tools/add_music.py VIDEO.mp4 TRACK.mp3 --mode voice --voiceover voice.wav --start 1
```

A 20-second Hindi reel took 4 to 8 minutes on our laptop.

**How to get clean Hindi out of Chatterbox** (proved on a 2:27 film):

1. Make each sentence separately.
2. Limit the length of the result, because the model sometimes runs on.
3. Make 3 or 4 versions with different `--seed` values.
4. Transcribe every version with Whisper and compare it with the script. Keep the closest.
5. **Cut at the end of the last real word.** Most of the "garbling" was meaningless sound *after* the sentence, and Whisper often does not show it. So listen as well.
6. Join the pieces, transcribe the whole once more, and check that the last line is not cut off.

Settings that worked: `cfg_weight` 0.0 (less foreign accent), `exaggeration` 0.45 to 0.5.

**Copying a real person's voice only with that person's clear permission.** On YouTube, declare realistic synthetic voices or scenes under "Altered or synthetic content".

---

# Part 10. Colour and picture

- **Order:** correct exposure and white balance → match the shots to each other → only then a look. **[Book]**
- Skin must look natural. Remove green or magenta casts first. Warm colours feel positive, cold ones negative. **[Book]**
- Trust scopes (waveform, RGB parade) as well as your eyes. **[Book]**
- Gentle starting point for dull phone video: `hqdn3d=2:1.5:3:3,unsharp=5:5:0.5,eq=brightness=0.03:contrast=1.05`.
- **HDR phone video** must be converted, or it looks grey and flat (recipe 11.2).
- **Photos:** you may improve light, noise and sharpness. Never add, remove or change anything in the scene. No AI filling of details. Start from the original file, not from a copy that WhatsApp has compressed.
- **Hiding a face:** crop or choose another shot first. Blur only when there is no other way, make it strong, and check every frame, because the face moves. A weak blur can still be recognised.

---

# Part 11. Recipes

Run everything from the main folder in Git Bash, after `export PATH="/d/Video-Project/05_Tools/ffmpeg:$PATH"`.

## 11.1 Look at new footage

```bash
ffprobe -v error -show_entries stream=codec_name,width,height,r_frame_rate,pix_fmt,color_transfer:format=duration -of default=nw=1 IN.mov
ffmpeg -v error -y -i IN.mov -vf "fps=1/6,scale=384:-2,tile=7x8" -frames:v 1 contact.jpg
```

The second line gives one picture with a frame every 6 seconds (56 frames, so about 5½ minutes). Change `1/6` and `7x8` for other lengths. `color_transfer` = `arib-std-b67` or `smpte2084` means HDR.

## 11.2 HDR footage to normal colour

```bash
ffmpeg -v error -y -i IN.mov -an -vf "zscale=t=linear:npl=550,format=gbrpf32le,zscale=p=bt709,tonemap=mobius,zscale=t=bt709:m=bt709:r=tv:d=error_diffusion,format=yuv420p,fps=30" -c:v libx264 -preset veryfast -crf 14 -g 30 -color_primaries bt709 -color_trc bt709 -colorspace bt709 mezz.mp4
```

`npl` sets the brightness (we used 550 for the long film and 300 for a reel); compare a few frames. This high-quality in-between file ("mezzanine") makes all later steps faster. For long footage, split it into 3 parts, run them at the same time and join them. **Do not use this on normal footage**; there `-vf fps=30,format=yuv420p` is enough.

## 11.3 Quick edits with ffmpeg-skill

```bash
S="node 05_Tools/node_modules/ffmpeg-skill/bin/ffmpeg-skill.js"
$S edit IN.mp4 -o OUT.mp4 --from 0:10 --to 0:40 --lufs -14          # cut
$S edit A.mp4 B.mp4 -o OUT.mp4 --crossfade 1                        # join
$S edit IN.mp4 -o OUT.mp4 --frame 9:16                              # vertical, follows a face
$S edit IN.mp4 -o OUT.mp4 --captions subs.srt                       # burn in subtitles
$S look IN.mp4                                                      # twelve moments in one picture
$S check IN.mp4 --platform youtube                                  # is it ready?
```

For music use `add_music.py` instead, because it knows the credits.

## 11.4 Photo reel, 15 to 20 seconds

Five photos of about 3 seconds each with a slow zoom, a short text above, an end card. Our layout: white background, logo on top, one line of text at y = 440, a square photo from y = 600 to 1680 between two orange lines. Zoom only 8%, alternately in and out. Crossfade 0.25 s. The script `photo_reel.sh` (Appendix A) builds the picture part; then:

```bash
python 05_Tools/add_music.py silent.mp4 TRACK.mp3 --mode replace --start 1 -o 06_Output/photo-reel.mp4
```

## 11.5 Reel from video clips, cut to the beat

`reel.py` (Appendix A) is the program behind our 20-second reel. At the top you set the source, the photo, the logo, and a list: start second, number of beats, crop position, text. It cuts on the beat, adds a light 5% zoom, lets each word pop in within 0.13 s, and makes a check picture of all shots. Copy it into a work folder, change the list, run it, then add music in `replace` mode.

## 11.6 Vertical video from wide footage without hard cropping

The picture stays whole in the middle over a blurred, darkened copy of itself:

```bash
ffmpeg -v error -y -ss 5 -t 4 -i IN.mp4 -filter_complex "[0:v]fps=30,split[a][b];[a]scale=1080:1920:force_original_aspect_ratio=increase,crop=1080:1920,gblur=sigma=40,eq=brightness=-0.12[bg];[b]scale=1080:-2:flags=lanczos[fg];[bg][fg]overlay=0:(H-h)/2-60,setsar=1,format=yuv420p[v]" -map "[v]" -map 0:a? -c:v libx264 -crf 16 -c:a aac OUT.mp4
```

Crop the sides moderately first (`crop=W:H`) so that the picture in the middle becomes larger.

## 11.7 Long talking video in three formats

This is how the ration kit film became a YouTube, a Facebook and a 75-second Instagram version.

1. Make a work folder and copy the contents of `05_Tools/long-video-builder/` into it, plus your `logo.png`.
2. Make `mezz.mp4` (11.2, exactly 30 fps, picture 1920×1080) and `dn/o.wav` (9.1).
3. Transcribe:
   `05_Tools/voice/asrenv/Scripts/python.exe 05_Tools/transcribe.py original.mov d.json --lang hi --prompt "names and special words"`
4. Fill in `data.py` from the transcript. **All times refer to the original recording**, not to the finished video:

| Name | Meaning |
|---|---|
| `FULL`, `SHORT` | the pieces to keep, as (start, end) |
| `HOOK`, `HOOK_SHORT` | the two lines at the beginning |
| `SUBS` | corrected subtitles: start, end, text |
| `CARDS` | labels: start, end, name, amount, number |
| `ZOOM` | places with a slight zoom, to hide jump cuts |
| `POP` | moments for the like/follow icons |
| `CROP_X` | horizontal position of the square crop; may change over time |
| texts | title, website, account, appeal, contact and offer lines (may be empty) |

5. `python icons.py` draws the button rows.
6. `python build.py wide --plan` checks times and subtitles only. It warns about lines that are too long or too fast. Correct those first.
7. `python build.py wide --preview`, look at frames, then the real run: `wide`, `tall`, `short`. Each makes a silent video, an `.srt`, and a cut voice track.
8. Even out the voice (9.2) → `wide_v2.wav`, and so on.
9. Join voice and music:
   `python 05_Tools/add_music.py wide_silent.mp4 bed_full.wav --mode voice --voiceover wide_v2.wav -o 06_Output/film_youtube.mp4`
10. Do the checks in Part 18, then copy to the hub.

**Known limits:** the builder was made for this one film, for 1080p wide footage with one speaker. The wide version does not crop each shot separately, so the clean-frame rule (7.5) has to be done beforehand or by hand. Hindi words are written to the picture through FFmpeg's `ass` filter, which joins the letters correctly.

## 11.8 A computer voice on a finished reel

Write the voice file (5.7) with the start seconds of each shot → make the voice → read the printed end times; no sentence may run into the next → mix → transcribe the finished video as a check.

## 11.9 Thumbnail or cover

```bash
ffmpeg -v error -y -ss 12.4 -i VIDEO.mp4 -frames:v 1 -q:v 2 frame.jpg
```

One clear object or face, 3 to 5 large words, strong contrast, readable at the size of a stamp. The text makes the same promise as the title and is true. For reels, choose a cover frame whose text sits in the middle, because the profile grid crops the edges.

---

# Part 12. Export and technical checks

| Setting | Value |
|---|---|
| File | MP4 with fast start, H.264 High Profile, progressive, 4:2:0, BT.709 **[Standard, YouTube]** |
| Sound | AAC-LC, 48 kHz, stereo, 384 kbps |
| Frame rate | the same as filmed (we work in 30) |
| Reels / Shorts | 1080×1920 |

| YouTube, normal colour | 24-30 fps | 48-60 fps |
|---|---|---|
| 1080p | 8 Mbps | 12 Mbps |
| 1440p | 16 Mbps | 24 Mbps |
| 4K | 35-45 Mbps | 53-68 Mbps |

```bash
# size, frame rate, length
ffprobe -v error -show_entries stream=codec_name,width,height,r_frame_rate:format=duration -of csv=p=0 OUT.mp4
# black pictures
ffmpeg -hide_banner -i OUT.mp4 -vf blackdetect=d=0.05 -an -f null - 2>&1 | grep black_start
# loudness and peak
ffmpeg -hide_banner -i OUT.mp4 -af ebur128=peak=true -f null - 2>&1 | tail -12
# two frames per second in one picture, for looking through (up to 16 s; enlarge the grid for more)
ffmpeg -v error -y -i OUT.mp4 -vf "fps=2,scale=200:-2,tile=11x3" -frames:v 1 check.png
# proof that the original is unchanged: run before and after, compare
sha256sum original.mov
```

---

# Part 13. Captions, titles, publishing

## 13.1 The message on the video and the text below it

1. **Message on top (first 3 seconds):** 3 to 6 words, a question or an unfinished thought. Name and logo come later. Not at the very top, not in the lower 35%.
2. **First caption line:** does not repeat the message but carries it on. It has to work alone, since only about 125 characters show in the feed. It contains words people search for.
3. **One request:** follow, *or* a question, *or* share.
4. **4 to 5 hashtags:** 1 own, 2 on the subject, 1 or 2 on the cause or place. No #viral, no #trending.
5. **First comment by us:** an easy question everyone can answer. Reply to those who answer.

**Examples (Daan)**

| Video | On the video | First caption line | First comment |
|---|---|---|---|
| Ration kit, 20 s | इस थैले में क्या है? | 18 चीज़ें, एक थैला, एक परिवार की रसोई। | आपकी रसोई में सबसे पहले क्या ख़त्म होता है: आटा, चावल या तेल? |
| Kitchen, 16 s | हर शाम यह देग खुलती है | भाप उठी, और लाइन लग गई। | आपके घर में आज क्या बना है? |
| Ration kit, 75 s | कुछ लोग माँग नहीं पाते | भूख सबको दिखती नहीं। | क्या आपने भी कभी किसी को चुपचाप मुश्किल में देखा है? |

**Last screens that invite without begging:** "अगली किट किसके घर? फ़ॉलो करें" · "कल फिर खुलेगी। फ़ॉलो करें" · "उन तक पहुँचने में साथ रहें"

## 13.2 YouTube

- **Title:** the search words first, the brand last. Example: "राशन किट में क्या-क्या होता है? पूरा थैला खोलकर देखिए | Daan Foundation".
- **Description:** the first two lines say what is in the video. Then details, website, Instagram link, music credit if needed.
- Upload the `.srt`. For longer videos add chapters (`0:00 Start`).
- Pin a comment with a question.

## 13.3 The hub: how a video is delivered

`Social-Media-Hub/Social-Media/2026-12-27_Reel-Community-Kitchen.mp4` with a `.txt` of the same name (title, caption, hashtags, first comment, music and credit) and, for speech, an `.srt`. Name = date_subject. Add `_Facebook` or `_Instagram` only if it is made for one of them. Fill in the README table and mark it when it is posted.

## 13.4 Posting

- **By hand:** Meta Business Suite for Facebook and Instagram, YouTube Studio for YouTube. If you add Meta's own music to a reel there, we could no longer schedule it for Instagram, so we put the music into the file beforehand.
- **By browser with Claude in Chrome:** possible, but slow. Scheduling 18 posts and 9 shares took about 50 minutes, and uploads were limited to 10 MB, so large videos were chosen by hand.
- **By Meta's official interface (API):** the owner has a tool of our own, `meta_post.py`, not contained in this file. It checks captions for prices and phone numbers and does not post anything twice. Facebook can schedule; Instagram's interface cannot, so a timer on a server must start the post. On 27 December 2026 the token had been checked, but no real post had been sent with it. You need your own Meta app, a system user and a token.
- A published reel's video cannot be exchanged. A correction means deleting and uploading again, which loses all views. **Check before posting.**
- Do not upload the same file repeatedly; share the existing post with a new line.

## 13.5 Rhythm and comments

- A rhythm you can keep beats a short burst. The Daan plan: 2 posts a day, at most 2 new videos a week, one main subject in 8 of 14 posts.
- Order of material: new video → new photo → old photo with new text → text card.
- Answer questions first and completely. Thank people briefly, each time in different words.
- Do not hide criticism that may be true. Complaints about money, refunds or fraud go to the owner at once. Hide abuse, hate and spam.
- Never: buy followers, automatic likes and follows, fake comments.

---

# Part 14. Measuring and improving

**Every Monday, 20 minutes:**

1. Write down views, viewers, average watch time, 3-second views, shares, comments, new followers.
2. Compare with your own median, reels and photos separately.
3. Read the signs:

| Sign | Likely reason | Next step |
|---|---|---|
| Few views | hook or first picture is weak | new first 3 seconds |
| Views, but short watch time | slow start, repeated content | cut earlier, change faster |
| Watched, but not shared | no feeling, no use | clearer meaning, "send it to one person" |
| Views, but no followers | profile does not say what you do | bio, pinned posts, series |
| Drop at one point on YouTube | that scene | look at it, change the pattern in the next script |

4. Test **one** thing at a time: the same kind of video with two different hooks. Repeat the winner.
5. Say nothing final about fewer than 6 videos, and do not call a post a failure in its first 24 hours.
6. Write the result into `WORK-LOG.md`, and lasting lessons into this skill.

**What our first figures suggested (few posts, only a hint):** video did better than real photos, and real photos better than text cards. The best was the founder explaining the kit personally: 357 views and 17 reactions in 18 hours, against 23 to 93 views for most photos. Older reels were watched for only 4 to 5 seconds on average, the founder's for 14.

---

# Part 15. Safety, law, consent, dignity

- **Flashing:** never more than 3 flashes per second on more than a quarter of the screen. Deep red is especially dangerous. It can cause seizures. **[Standard, ITU and WCAG]**
- **Paid content in India (ASCI):** if there was money, a free product or any benefit, show "Ad", "Sponsored" or "Collaboration" clearly, not hidden among hashtags. Up to 15 s: at least 3 s. 15 s to 2 min: one third of the video. Longer: as long as the brand is the subject. **[Standard]** Read the current version before a paid job.
- **Health and finance advice:** show the person's qualification at the beginning. **[Standard]**
- **Copyright:** you need the right to music, photos, clips and fonts. CC: name author, source and licence. ND: do not edit. NC: not for commercial videos. Nothing from Google Images.
- **Books and studies you downloaded** belong to their authors. Free to read does not mean free to pass on. That is why this file gives links and not copies.
- **AI:** declare realistic AI scenes and voices. Never copy real people without permission. YouTube also refuses to pay for mass-produced, near-identical videos.

**People and dignity [Owner, and a good rule for everyone]:**

1. Recipients of help and children are not recognisable. Team members may be shown if they agree.
2. If you do not know who somebody is, ask. Do not guess.
3. Zoom in on every shot before publishing. Faces also hide in the background, in mirrors and on phone screens.
4. No name, address, illness or story of a person without permission.
5. The caption says only what the picture really shows. A quilt is not a blanket. Old footage is not "today".
6. Look at signs and stickers in the picture: phone numbers, house numbers, number plates, prices.
7. Words such as "poor thing" or "beggar" are not used. Say "a family", "people in need".

---

# Part 16. Animated and AI-generated story videos

From a sister project of narrated stories. Use it when there is no footage.

## 16.1 Two ways

**A. Drawn by our own program.** Python with `skia-python` draws figures, places and movement; FFmpeg joins picture and sound. We made a 2:27 film with 28 scenes in this way, including self-made music. Advantage: free, no licence questions, always the same figure. Disadvantage: the look is simple and each new scene means programming. Order of work: voice samples → choose the best → timeline and subtitles → draw scenes → music and effects → join.

**B. An AI video service** makes short clips (for example 8 seconds each) from text and a reference picture. Claude Code itself does not generate live-action video; it writes the script and the prompts and joins the clips.

## 16.2 Rules for clip prompts

1. **Lock the script first.** Then divide it: at most 15 spoken words per 8-second clip.
2. **Each prompt stands alone.** The service does not remember the previous clip. Repeat the figure, clothes, place, light, action, camera, exact sentence, voice and exclusions word for word every time.
3. **One reference picture per figure**, approved once and used in every clip. Do not make it again each time.
4. **One voice**, described with the same block of text in every clip.
5. **Give the action a time:** "0-3 s he looks down; 3-8 s he slowly raises his eyes to the camera".
6. **Say what must not appear:** text, logos, extra people, extra fingers, visible lamps.
7. **Real skin needs words:** pores, slight asymmetry, worn cloth, natural daylight.
8. **Test one figure clip and one scenery clip before paying for the rest.** Check each clip before making the next.
9. **Put everything in one package:** instructions, reference pictures, script, all prompts, editing order, checklist. Check it twice.

The prompt template is in Part 19.

## 16.3 Script and look

- Order that worked: the viewer's own experience → short introduction → main content → deeper meaning → closing line.
- Show the narrator only at the beginning and end; elsewhere show pictures of what is said.
- Hard limit of 3 minutes, about 375 words.
- Sources are checked in research, but not recited in the video.
- Effects tell the story: crickets for night, a heartbeat for fear, a page turning for old books, one second of silence before the turning point.

---

# Part 17. Mistakes we made

| What happened | What we do now |
|---|---|
| Light glare and clutter stayed at the edges of the 16:9 film | the clean-frame check is required for every video |
| Labels covered the speaker's face | labels sit in the band outside the picture; look at a frame of each one |
| Facebook's caption covered labels, button and website | lower 35% stays free |
| Labels came with the word, not with the object | time them to the hand |
| The speaker said an old weight | that part was cut and the label shows the correct figure; read figures before recording |
| The last sentence of the voice-over was cut off | check end times; transcribe the finished video |
| The Hindi voice "talked nonsense" | short pieces, several versions, cut after the last word |
| Finished reels lay in several folders and could not be found | everything finished goes to the hub at once |
| Samples and copies used 1.7 GB | weekly cleaning, with comparison before deletion |
| HDR phone video looked washed out | convert it first (11.2) |
| A black or flashing picture between clips | `blackdetect` and a contact sheet every time |
| The first FFmpeg download was damaged | compare the checksum |
| Voice packages disturbed each other | separate Python environments |
| The account name changed and old text still had the old one | name and links are listed once in `CLAUDE.md`; search all templates after a change |
| A reel said something the picture did not prove | the hook must be true for this footage |
| An 8-second AI-looking clip was among the footage | not published as real work |

---

# Part 18. Checklists

## 18.1 Before every export

**Content**
- [ ] There is a reason to stay in the first 5 seconds
- [ ] One message, one request; every shot adds something
- [ ] Every fact, number and name is checked; no `[check]` is left
- [ ] The promise of hook, title and thumbnail is kept

**Picture**
- [ ] All four edges are clean: no glare, lamp, cable, clutter
- [ ] Nothing important cropped; enlargement up to 120%
- [ ] No black, frozen, doubled or flashing pictures
- [ ] Colours of the shots match; skin looks natural
- [ ] No recognisable face without permission; no phone number or price that should not be there

**Text**
- [ ] Text, logo and subtitles are in the safe area, not over each other or a face
- [ ] Spelling, timing and reading speed of the subtitles are right
- [ ] Like/follow icons, appeal and end card are there, with the current account name

**Sound**
- [ ] Speech is clear with the phone speaker and with headphones
- [ ] About -14 LUFS, peak below -1 dBTP (measured)
- [ ] The last word is not cut off

**File**
- [ ] Size, frame rate, length and sound are checked with ffprobe
- [ ] The original is unchanged
- [ ] Music licence noted; credit line in the caption if needed; label if paid

## 18.2 Before publishing

- [ ] Watched once completely on a phone, with sound
- [ ] Watched once without sound
- [ ] Video, `.txt` and `.srt` are in the hub; table filled in
- [ ] Caption: strong first line, one request, 4 to 5 hashtags, links work
- [ ] Preview in the app: nothing is covered
- [ ] Owner's yes, if faces, new claims, money or advertising are involved

## 18.3 Review out of 10

Give 0 to 2 points each for **truth**, **dignity**, **clarity**, **trust** and **easy next step**. Below 7: improve before publishing. If a fixed rule is broken (false claim, face without permission, unclear licence), it is not published, whatever the score.

---

# Part 19. Templates

## 19.1 Brief

```
Title:
Purpose (one sentence):
Audience:
Platform, frame, length, language:
Message (one sentence):
One request:
Facts and their sources:
Must appear:
Must not appear:
Material available:
Deadline:
```

## 19.2 Scene card

```
SCENE [no.] - [name]                    [start-end in seconds]
Purpose:         what the viewer gets from it (one sentence)
Voice:           the full spoken text with delivery marks
Picture:         shot, action, B-roll
Text on screen:
Music:           mood and level
Effect:
Feeling:         one or two words
Delivery:        speed, pauses, stress
Transition:
Source:          for every fact
```

## 19.3 Shot list

```
| No. | Scene | Size | Action | Camera height/movement | Sound | Prop | Seconds | Done |
```

## 19.4 Caption file

```
TITLE (YouTube):
ON THE VIDEO (first 3 seconds):
CAPTION:

HASHTAGS:
FIRST COMMENT:
LINKS:
MUSIC: title, source; credit line if needed
```

## 19.5 Prompt for an AI clip

```
CLIP [no.] of [total], vertical 9:16, 8 seconds, photorealistic.
FIGURE: use the attached reference exactly. [age, face, hair, clothes, in full]
PLACE: [...]   LIGHT: [direction, softness; source not visible]
ACTION: 0-3 s [...]; 3-8 s [...]
CAMERA: [size, height, movement]
SPOKEN WORDS (exactly these, nothing else): "[max. 15 words]"
VOICE: [the same block in every clip]
SOUND: [quiet surroundings, no music]
AVOID: text, subtitles, logos, other people, [...]
```

## 19.6 Useful messages to Claude

```
Look through 00_Originals/X.mov. Show me a contact sheet, tell me the best
moments with times, what is unusable and why, and suggest three videos from it.
```
```
Write 8 hooks for this video: picture, spoken line, and 3 to 6 words on screen.
Mark which ones are true for this footage. Recommend one and say why.
```
```
Write a 60-second script in simple Hindi in three columns. One idea per sentence,
under 15 words. Mark every fact I have to confirm.
```
```
Plan a shoot of one hour with one phone for this script: shot list in order of
importance, places, props, light, what the person should say in their own words.
```
```
Make the edit plan first and wait for my yes. Then a quick preview, then the final.
```
```
Check this finished video against Part 18. Measure, look at frames, and tell me
honestly what is weak. Change nothing.
```
```
This is lasting feedback: [...]. Add it to the skill as a rule and log it.
```

---

# Part 20. Sources

The exact pages for the marks in this file. Platform rules change, so check the Google, YouTube, Netflix, Meta and ASCI pages again from time to time.

**Books:** Video Production Handbook I (LibreTexts), <https://human.libretexts.org/Courses/City_College_of_San_Francisco/Video_Production_Handbook_I> · Post-Production Basics (Univ. Göttingen), <https://www.uni-goettingen.de/de/document/download/42581e305ed08c3c2dd72546d87db11d.pdf/Post-Production_Basics.pdf> · DaVinci Resolve 20 guides (Beginner's, Editor's, Colorist, Fairlight Audio, Fusion), free at <https://documents.blackmagicdesign.com/UserManuals/DaVinci-Resolve-20-Editors-Guide.pdf> and the matching addresses.

**Attention, cuts, engagement**

| Subject | Link |
|---|---|
| Engagement of short videos, 2024 (the first 5 seconds) | <https://arxiv.org/pdf/2410.00289> |
| Teaching videos, Guo 2014 | <https://up.csail.mit.edu/other-pubs/las2014-pguo-engagement.pdf> |
| Effective educational videos, Brame 2016 | <https://pmc.ncbi.nlm.nih.gov/articles/PMC5132380/> |
| Attention and continuity, Smith 2012 | <https://ualresearchonline.arts.ac.uk/id/eprint/21187/2/6679.pdf> |
| Cuts on movement | <https://ualresearchonline.arts.ac.uk/id/eprint/21152/2/4592cb6f-bad6-4ef9-a488-be3cb33fee43.pdf> |
| Pace of films, Cutting 2016 | <https://pmc.ncbi.nlm.nih.gov/articles/PMC5256470/> |
| Transitions and music, 2022 | <https://arxiv.org/pdf/2207.13479> |
| Match cuts, 2022 | <https://arxiv.org/pdf/2210.05766> |
| Wide to vertical, 2021 | <https://arxiv.org/pdf/2101.04051> |
| Logo placement, 2026 | <https://communicationtoday.sk/wp-content/uploads/10_Bacik-et-al._CT-1-2026.pdf> |
| Watching without sound, 2024 | <https://ueaeprints.uea.ac.uk/96946/1/PLOSOne_2024_e0306251.pdf> |
| Fast subtitles, 2018 | <https://journals.plos.org/plosone/article/file?id=10.1371/journal.pone.0199331&type=printable> |
| Music in data videos, 2026 | <https://arxiv.org/pdf/2601.17893> |

**Standards**

| Subject | Link |
|---|---|
| Google ABCD of effective ads | <https://services.google.com/fh/files/misc/core_abcds_of_effective_creative.pdf> |
| YouTube upload settings | <https://support.google.com/youtube/answer/1722171?hl=en> |
| YouTube retention figures | <https://support.google.com/youtube/answer/9314415> |
| YouTube: altered or synthetic content | <https://support.google.com/youtube/answer/14328491> |
| Netflix subtitles, general | <https://backlothelp.netflix.com/hc/en-us/articles/215758617> |
| Netflix subtitles, Hindi | <https://backlothelp.netflix.com/hc/en-us/articles/115003196707> |
| BBC subtitle guidelines | <https://www.bbc.co.uk/accessibility/forproducts/guides/subtitles/> |
| EBU R 95 safe areas | <https://tech.ebu.ch/docs/r/r095.pdf> |
| EBU R 128 loudness | <https://tech.ebu.ch/docs/r/r128.pdf> |
| W3C accessible audio and video | <https://www.w3.org/WAI/media/av/> |
| Three flashes | <https://www.w3.org/WAI/WCAG22/Understanding/three-flashes-or-below-threshold.html> |
| ASCI influencer rules 2025 | <https://www.ascionline.in/social/wp-content/uploads/2025/04/ASCI-Influencer-Guidelines.pdf> |
| Adobe: safe areas of the apps | <https://helpx.adobe.com/express/web/publish-and-share/share-to-social-media/optimize-your-design-for-social-media-using-social-safezones.html> |

**Tools:** FFmpeg builds <https://github.com/GyanD/codexffmpeg> · ffmpeg-skill <https://github.com/kajisho5/ffmpeg-skill> · faster-whisper <https://github.com/SYSTRAN/faster-whisper> · DeepFilterNet <https://github.com/Rikorose/DeepFilterNet> · Kokoro <https://huggingface.co/hexgrad/Kokoro-82M> · Chatterbox <https://github.com/resemble-ai/chatterbox> · Fluent Emoji <https://github.com/microsoft/fluentui-emoji>

---

# Appendix A. The code of every tool

These are the programs of the working project. For this handover, fixed folders were replaced by the setting `VIDEO_ROOT`, and private contact and price lines by fields in `data.py`. Comments and messages inside some tools are in Hindi; Claude can translate them if you ask.

If your main folder is not `D:/Video-Project`, set it once per Git Bash window: `export VIDEO_ROOT="E:/My-Videos"`.

**What was tested on 27 December 2026.** The tools were extracted from this file into an empty folder and run on real footage, on Windows 11: the three-format builder on a 20-second piece, both reel tools, all three music modes, the English voice, speech to text, and the quick edit commands in 11.3. **Not tested:** the downloads in Part 2 on a completely new computer, Mac or Linux, and `make_voice_hindi.py` in this run (it is an exact copy of the one used in the project).

| File | Job | Run with |
|---|---|---|
| `add_music.py` | music, voice-over, loudness, credit line | normal Python |
| `transcribe.py` | speech to text with word times (JSON) | `asrenv` |
| `make_voice.py` | English computer voice (Kokoro) | normal Python |
| `make_voice_hindi.py` | Hindi computer voice (Chatterbox) | `cbenv` |
| `icons.py` | like/follow/subscribe rows | normal Python, in the work folder |
| `data.py` | all content of a long video; the example is a short one | - |
| `build.py` | long talking video in three formats | normal Python, in the work folder |
| `reel.py` | reel from clips, cut to the beat | normal Python, in the work folder |
| `photo_reel.sh` | reel from five photos | Git Bash, in the work folder |

## 05_Tools/add_music.py

<!-- file: 05_Tools/add_music.py -->
```python
"""वीडियो में बैकग्राउंड म्यूज़िक लगाता है। मूल फ़ाइल नहीं बदलती, नई फ़ाइल बनती है।

python "05_Tools/add_music.py" VIDEO MUSIC.mp3 --mode voice|ambient|replace [--start 0] [-o OUT.mp4]

voice   : कोई बोल रहा है; बोली के नीचे म्यूज़िक अपने आप दबेगा
ambient : रसोई/काम की असली आवाज़ हल्की, म्यूज़िक आगे
replace : मूल आवाज़ हटेगी, सिर्फ़ म्यूज़िक

--voiceover VO.wav : मूल आवाज़ की जगह यह वॉइस-ओवर (mode voice के साथ)
"""
import argparse, json, re, shutil, subprocess, sys, tempfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
LIBRARY = HERE.parent / "04_Music" / "library.json"
TARGET_I, TARGET_TP = -14, -1.5  # AAC बनने पर पीक थोड़ा बढ़ता है, इसलिए -1 की जगह -1.5


def find_ffmpeg():
    local = HERE / "ffmpeg" / "ffmpeg.exe"
    exe = str(local) if local.exists() else shutil.which("ffmpeg")
    if not exe:
        sys.exit("ffmpeg नहीं मिला: 05_Tools/ffmpeg/ffmpeg.exe रखें")
    return exe


def run(args):
    r = subprocess.run(args, capture_output=True, text=True, encoding="utf-8", errors="replace")
    if r.returncode:
        sys.exit("ffmpeg में गड़बड़:\n" + r.stderr[-1500:])
    return r.stderr


def probe(ff, path):
    err = subprocess.run([ff, "-hide_banner", "-i", str(path)], capture_output=True,
                         text=True, encoding="utf-8", errors="replace").stderr
    m = re.search(r"Duration: (\d+):(\d+):([\d.]+)", err)
    if not m:
        sys.exit(f"फ़ाइल पढ़ी नहीं गई: {path}")
    h, mi, s = m.groups()
    return int(h) * 3600 + int(mi) * 60 + float(s), "Audio:" in err


def loudness(ff, args):
    """(औसत LUFS) ; पूरी खामोशी हो तो None"""
    err = run([ff, "-hide_banner", *args, "-f", "null", "-"])
    v = float(re.search(r"I:\s+(-?[\d.]+|-inf) LUFS", err[err.rindex("Summary:"):])[1])
    return v if v > -69 else None


FMT = "aresample=48000,aformat=sample_fmts=fltp:channel_layouts=stereo"


def build_graph(mode, dur, start, music_lufs, own_lufs):
    # loudnorm का डायनेमिक मोड खाली जगह में म्यूज़िक उठा देता है, इसलिए हर जगह स्थिर गेन
    fade = min(2.0, dur / 4)
    level = {"voice": -26, "ambient": -18, "replace": -16}[mode]
    music = (f"[1:a]{music_cut(dur, start)},{FMT},volume={level - music_lufs:.2f}dB,"
             f"afade=t=in:d=0.5,afade=t=out:st={dur - fade}:d={fade}")
    if mode == "replace":
        return music + "[mix]"
    own_level = -16 if mode == "voice" else -30
    own = f"[0:a]{FMT},volume={own_level - own_lufs:.2f}dB,apad,atrim=duration={dur}"
    if mode == "ambient":
        return f"{music}[m];{own}[v];[v][m]amix=inputs=2:duration=longest:normalize=0[mix]"
    return (f"{music}[m];{own},asplit[v][key];"
            "[m][key]sidechaincompress=threshold=0.03:ratio=3:attack=20:release=600[d];"
            "[v][d]amix=inputs=2:duration=longest:normalize=0[mix]")


def music_cut(dur, start):
    return f"atrim=start={start},asetpts=PTS-STARTPTS,atrim=duration={dur}"


def finish(gain):
    # 192 kHz पर लिमिटर, ताकि True Peak भी काबू में रहे
    return (f";[mix]volume={gain:.2f}dB,aresample=192000,"
            f"alimiter=limit={10 ** (TARGET_TP / 20):.4f}:level=false:attack=5:release=50,aresample=48000[o]")


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    sys.stderr.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("video", type=Path)
    ap.add_argument("music", type=Path)
    ap.add_argument("--mode", choices=["voice", "ambient", "replace"], required=True)
    ap.add_argument("--start", type=float, default=0, help="म्यूज़िक किस सेकंड से शुरू हो")
    ap.add_argument("-o", "--out", type=Path)
    ap.add_argument("--voiceover", type=Path, help="वॉइस-ओवर की WAV/MP3")
    a = ap.parse_args()
    ff = find_ffmpeg()
    out = a.out or a.video.with_name(a.video.stem + "_music.mp4")
    if out.exists():
        sys.exit(f"{out} पहले से है; -o से दूसरा नाम दें")
    dur, has_audio = probe(ff, a.video)
    if a.voiceover:
        if a.mode != "voice":
            sys.exit("--voiceover के साथ --mode voice दें")
        vdur, _ = probe(ff, a.voiceover)
        if vdur > dur + 0.05:
            sys.exit(f"वॉइस-ओवर ({vdur:.1f}s) वीडियो ({dur:.1f}s) से लंबा है")
        tmp = tempfile.TemporaryDirectory()
        mixed = Path(tmp.name) / "vo.mov"
        run([ff, "-hide_banner", "-i", str(a.video), "-i", str(a.voiceover), "-map", "0:v:0", "-map", "1:a:0",
             "-c:v", "copy", "-af", "apad", "-t", str(dur), "-c:a", "pcm_s16le", str(mixed)])
        a.video, has_audio = mixed, True
    mdur, _ = probe(ff, a.music)
    if a.start >= mdur:
        sys.exit("--start म्यूज़िक की लंबाई से ज़्यादा है")
    mode = a.mode
    if mode != "replace" and not has_audio:
        print("वीडियो में आवाज़ नहीं है, सिर्फ़ म्यूज़िक लगेगा")
        mode = "replace"
    inputs = ["-i", str(a.video), "-stream_loop", "-1", "-i", str(a.music)]
    music_lufs = loudness(ff, [*inputs, "-filter_complex", f"[1:a]{music_cut(dur, a.start)},ebur128[o]", "-map", "[o]"])
    if music_lufs is None:
        sys.exit("म्यूज़िक का यह हिस्सा खामोश है; --start बदलें")
    own_lufs = None
    if mode != "replace":
        own_lufs = loudness(ff, ["-i", str(a.video), "-map", "0:a:0", "-af", "ebur128"])
        if own_lufs is None:
            print("वीडियो की आवाज़ खामोश है, सिर्फ़ म्यूज़िक लगेगा")
            mode = "replace"
    graph = build_graph(mode, dur, a.start, music_lufs, own_lufs)
    gain = 0.0
    for _ in range(2):  # लिमिटर थोड़ा दबाता है, इसलिए दूसरी बार नापकर सुधार
        now = loudness(ff, [*inputs, "-filter_complex", graph + finish(gain) + ";[o]ebur128[e]", "-map", "[e]"])
        gain += TARGET_I - now
    final = finish(gain)
    run([ff, "-hide_banner", "-n", *inputs, "-filter_complex", graph + final, "-map", "0:v:0", "-map", "[o]",
         "-c:v", "copy", "-c:a", "aac", "-b:a", "384k", "-ar", "48000", "-movflags", "+faststart", str(out)])
    err = run([ff, "-hide_banner", "-i", str(out), "-map", "0:a", "-af", "ebur128=peak=true", "-f", "null", "-"])
    tail = err[err.rindex("Summary:"):]
    print("बनी:", out)
    print("लाउडनेस", re.search(r"I:\s+(\S+ LUFS)", tail)[1], "| पीक", re.search(r"Peak:\s+(\S+ dBFS)", tail)[1])
    if LIBRARY.exists():
        for t in json.loads(LIBRARY.read_text(encoding="utf-8")):
            if Path(t["file"]).name == a.music.name:
                if not t["credit"]:
                    print("\nइस ट्रैक में क्रेडिट ज़रूरी नहीं। लाइसेंस:", t["license"])
                    return
                print("\nपोस्ट के कैप्शन/डिस्क्रिप्शन में यह ज़रूर डालें:\n" + t["credit"])
                return
    print("\nइस ट्रैक का क्रेडिट/लाइसेंस सूची में नहीं है; पोस्ट से पहले जाँचें")


if __name__ == "__main__":
    main()
```

## 05_Tools/transcribe.py

<!-- file: 05_Tools/transcribe.py -->
```python
"""बोली से लिखाई, हर शब्द के समय के साथ (faster-whisper, MIT, ऑफ़लाइन)।

"05_Tools/voice/asrenv/Scripts/python.exe" "05_Tools/transcribe.py" VIDEO_OR_AUDIO OUT.json [--lang hi] [--prompt "नाम और खास शब्द"]
"""
import argparse, json, os, subprocess, sys
from pathlib import Path

HERE = Path(__file__).resolve().parent
os.environ.setdefault("HF_HOME", str(HERE / "voice" / "hf"))
import numpy as np
from faster_whisper import WhisperModel
from faster_whisper.vad import VadOptions, get_speech_timestamps

SR = 16000


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("media", type=Path)
    ap.add_argument("out", type=Path)
    ap.add_argument("--lang", default="hi")
    ap.add_argument("--prompt", default=None)
    a = ap.parse_args()
    raw = subprocess.run([str(HERE / "ffmpeg" / "ffmpeg.exe"), "-v", "error", "-i", str(a.media), "-vn", "-ac", "1",
                          "-ar", str(SR), "-f", "s16le", "-"], capture_output=True, check=True).stdout
    x = np.frombuffer(raw, np.int16).astype(np.float32) / 32768
    chunks = []  # चुप्पी पर काटे हुए, ज़्यादा से ज़्यादा ~14 सेकंड के टुकड़े
    for s in get_speech_timestamps(x, VadOptions(min_silence_duration_ms=250, speech_pad_ms=120, max_speech_duration_s=14)):
        b, e = s["start"], s["end"]
        if chunks and e - chunks[-1][0] < 14 * SR and b - chunks[-1][1] < 0.9 * SR:
            chunks[-1][1] = e
        else:
            chunks.append([b, e])
    m = WhisperModel("large-v3-turbo", device="cpu", compute_type="int8", cpu_threads=os.cpu_count() or 4)
    out = []
    for b, e in chunks:
        segs, _ = m.transcribe(x[b:e], language=a.lang, beam_size=4, word_timestamps=True, vad_filter=False,
                               condition_on_previous_text=False, initial_prompt=a.prompt)
        words = [(round(b / SR + w.start, 2), round(b / SR + w.end, 2), w.word, round(w.probability, 2))
                 for s in segs for w in s.words]
        out.append(dict(s=round(b / SR, 2), e=round(e / SR, 2), words=words))
        print(f"{b / SR:6.1f}-{e / SR:6.1f}", "".join(w[2] for w in words), flush=True)
    a.out.write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")


if __name__ == "__main__":
    main()
```

## 05_Tools/make_voice.py

<!-- file: 05_Tools/make_voice.py -->
```python
"""स्क्रिप्ट से वॉइस-ओवर की WAV बनाता है (Kokoro, Apache 2.0, ऑफ़लाइन)।

python "05_Tools/make_voice.py" SCRIPT.txt OUT.wav --voice hi-male|hi-female|en-female|en-male [--speed 1.0]

SCRIPT.txt की हर लाइन: शुरू_सेकंड | बोलने का वाक्य
"""
import argparse, sys, wave
from pathlib import Path

HERE = Path(__file__).resolve().parent / "voice"
sys.path.insert(0, str(HERE / "pylib"))
import numpy as np
from kokoro_onnx import Kokoro

VOICES = {"hi-male": ("hm_omega", "hi"), "hi-female": ("hf_alpha", "hi"),
          "en-female": ("af_heart", "en-us"), "en-male": ("am_michael", "en-us")}


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("script", type=Path)
    ap.add_argument("out", type=Path)
    ap.add_argument("--voice", choices=VOICES, required=True)
    ap.add_argument("--speed", type=float, default=1.0)
    a = ap.parse_args()
    if a.out.exists():
        sys.exit(f"{a.out} पहले से है; दूसरा नाम दें")
    voice, lang = VOICES[a.voice]
    k = Kokoro(str(HERE / "kokoro-v1.0.int8.onnx"), str(HERE / "voices-v1.0.bin"))
    track, end, sr = np.zeros(0, np.float32), 0.0, 24000
    for line in a.script.read_text(encoding="utf-8").splitlines():
        if not line.strip():
            continue
        start, text = line.split("|", 1)
        start = float(start)
        audio, sr = k.create(text.strip(), voice=voice, speed=a.speed, lang=lang)
        if start < end:
            print(f"! {start:.2f}s वाली लाइन पिछली से {end - start:.2f}s टकराती है; वाक्य छोटा करें या --speed बढ़ाएँ")
        i = int(start * sr)
        need = i + len(audio)
        if need > len(track):
            track = np.pad(track, (0, need - len(track)))
        track[i:need] += audio
        end = need / sr
        print(f"{start:5.2f} - {end:5.2f}  {text.strip()}")
    pcm = (np.clip(track / max(1e-6, np.abs(track).max()) * 0.9, -1, 1) * 32767).astype("<i2")
    with wave.open(str(a.out), "wb") as w:
        w.setnchannels(1)
        w.setsampwidth(2)
        w.setframerate(sr)
        w.writeframes(pcm.tobytes())


if __name__ == "__main__":
    main()
```

## 05_Tools/make_voice_hindi.py

<!-- file: 05_Tools/make_voice_hindi.py -->
```python
"""हिंदी वॉइस-ओवर (Chatterbox हिंदी मॉडल, MIT, ऑफ़लाइन, CPU पर धीमा)।

"05_Tools/voice/cbenv/Scripts/python.exe" "05_Tools/make_voice_hindi.py" SCRIPT.txt OUT.wav --length 20 [--ref नमूना.wav]

SCRIPT.txt की हर लाइन: शुरू_सेकंड | वाक्य
--ref : 10-15 सेकंड की साफ़ रिकॉर्डिंग, उसी जैसी आवाज़ बनेगी (सिर्फ़ उस व्यक्ति की अनुमति से)
"""
import argparse, os, subprocess, sys, tempfile, time
from pathlib import Path

HERE = Path(__file__).resolve().parent
MODEL = HERE / "voice" / "chatterbox-hi"
os.environ.setdefault("HF_HOME", str(HERE / "voice" / "hf-cache"))
import librosa, numpy as np, soundfile as sf, torch
from safetensors.torch import load_file
from chatterbox.mtl_tts import ChatterboxMultilingualTTS, Conditionals
from chatterbox.models.s3gen import S3Gen
from chatterbox.models.t3 import T3
from chatterbox.models.t3.modules.t3_config import T3Config
from chatterbox.models.tokenizers import MTLTokenizer
from chatterbox.models.voice_encoder import VoiceEncoder

MAX_TEMPO = 1.18


def load():
    ve = VoiceEncoder()
    ve.load_state_dict(load_file(MODEL / "ve.safetensors"))
    t3 = T3(T3Config.multilingual())
    t3.load_state_dict(load_file(MODEL / "t3_hi.safetensors"))
    s3 = S3Gen()
    miss = s3.load_state_dict(load_file(MODEL / "s3gen_v3.safetensors"), strict=False)
    if miss.missing_keys or miss.unexpected_keys:
        print("s3gen में फ़र्क:", miss.missing_keys[:5], miss.unexpected_keys[:5])
    tok = MTLTokenizer(str(MODEL / "grapheme_mtl_merged_expanded_v1.json"))
    conds = Conditionals.load(MODEL / "conds.pt", map_location="cpu")
    return ChatterboxMultilingualTTS(t3.eval(), s3.eval(), ve.eval(), tok, "cpu", conds=conds)


def tempo(audio, sr, factor):
    with tempfile.TemporaryDirectory() as d:
        a, b = Path(d) / "a.wav", Path(d) / "b.wav"
        sf.write(a, audio, sr)
        subprocess.run([str(HERE / "ffmpeg" / "ffmpeg.exe"), "-v", "error", "-i", str(a),
                        "-af", f"atempo={factor:.4f}", str(b)], check=True)
        return sf.read(b, dtype="float32")[0]


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    ap.add_argument("script", type=Path)
    ap.add_argument("out", type=Path)
    ap.add_argument("--length", type=float, required=True, help="वीडियो की लंबाई, सेकंड")
    ap.add_argument("--ref", type=Path)
    ap.add_argument("--cfg", type=float, default=0.0, help="0 = मूल आवाज़ का विदेशी लहजा कम")
    ap.add_argument("--exaggeration", type=float, default=0.5)
    ap.add_argument("--seed", type=int, default=7)
    a = ap.parse_args()
    if a.out.exists():
        sys.exit(f"{a.out} पहले से है; दूसरा नाम दें")
    lines = [l.split("|", 1) for l in a.script.read_text(encoding="utf-8").splitlines() if l.strip()]
    lines = [(float(s), t.strip()) for s, t in lines]
    t0 = time.time()
    m = load()
    if a.ref:
        m.prepare_conditionals(str(a.ref), exaggeration=a.exaggeration)
    print(f"मॉडल खुला: {time.time() - t0:.0f}s", flush=True)
    sr, track, end = m.sr, np.zeros(int(a.length * m.sr), np.float32), 0.0
    for n, (start, text) in enumerate(lines):
        limit = (lines[n + 1][0] if n + 1 < len(lines) else a.length) - 0.05
        t0 = time.time()
        torch.manual_seed(a.seed)
        x = m.generate(text, language_id="hi", cfg_weight=a.cfg, exaggeration=a.exaggeration)
        x = librosa.effects.trim(x.squeeze(0).numpy(), top_db=38)[0]
        start = max(start, end + 0.05)
        raw = len(x) / sr
        f = min(MAX_TEMPO, raw / max(0.1, limit - start))
        if f > 1:
            x = tempo(x, sr, f)
        end = start + len(x) / sr
        i = int(start * sr)
        x = x[:len(track) - i]
        track[i:i + len(x)] += x
        flag = "  ! समय से लंबा" if end > limit + 0.1 else ""
        print(f"{start:5.2f}-{end:5.2f} (मूल {raw:.2f}s, बनने में {time.time() - t0:.0f}s) {text}{flag}", flush=True)
    sf.write(a.out, track / max(1e-6, np.abs(track).max()) * 0.9, sr)


if __name__ == "__main__":
    main()
```

## 05_Tools/long-video-builder/icons.py

<!-- file: 05_Tools/long-video-builder/icons.py -->
```python
from PIL import Image,ImageDraw,ImageFont
import os
I=os.environ.get("VIDEO_ROOT","D:/Video-Project")+"/05_Tools/icons/"; F="C:/Windows/Fonts/segoeuib.ttf"
def row(kind,h,out):
    S=2;h*=S;f=ImageFont.truetype(F,int(h*.42));g=int(h*.18)
    btn={"yt":[("like","Like","#ffffff","#141B33"),(None,"SUBSCRIBE","#E62117","#ffffff"),("bell",None,"#ffffff",None)],
         "meta":[("like","Like","#ffffff","#141B33"),(None,"Follow","#1877F2","#ffffff"),("heart","Share","#ffffff","#141B33")]}[kind]
    P=[(ic,t,bg,fg,int(h*.44)+(int(h*.7) if ic else 0)+(int(h*.1) if ic and t else 0)+(int(f.getlength(t)) if t else 0)) for ic,t,bg,fg in btn]
    im=Image.new("RGBA",(sum(p[4] for p in P)+g*2,h));d=ImageDraw.Draw(im);x=0
    for ic,t,bg,fg,w in P:
        d.rounded_rectangle((x,0,x+w-1,h-1),h//4,fill=bg);q=x+int(h*.22)
        if ic: im.alpha_composite(Image.open(I+ic+".png").convert("RGBA").resize((int(h*.7),)*2,Image.LANCZOS),(q,int(h*.15)));q+=int(h*.8)
        if t:d.text((q,h//2),t,font=f,fill=fg,anchor="lm")
        x+=w+g
    im.resize((im.width//S,h//S),Image.LANCZOS).save(out)
row("yt",76,"pop_wide.png");row("yt",120,"end_wide.png");row("meta",96,"pop_tall.png");row("meta",124,"end_tall.png")
```

## 05_Tools/long-video-builder/data.py

<!-- file: 05_Tools/long-video-builder/data.py -->
```python
# All times are seconds in the ORIGINAL recording. Example: the first 20 seconds of a talk.
FULL=[(.8,11.9),(12.0,17.6)]
SHORT=[(5.2,11.9)]
HOOK=["इस थैले में क्या है?","18 ज़रूरी चीज़ें"]
HOOK_SHORT=["जो माँग नहीं पाते,","यह किट उनके लिए है"]
ZOOM=[(12.0,17.6,1.12)]                                   # start, end, enlargement (up to 1.2)
CARDS=[(6.0,9.0,"राशन किट","18 चीज़ें","1/1")]             # start, end, name, amount, number (or "")
SUBS=[(.9,5.1,"आइए, आज हम आपको राशन किट दिखाते हैं"),(5.2,7.7,"इस किट में क्या-क्या एसेंशियल चीज़ें हैं"),
(7.75,11.9,"इस किट को उन लोगों के लिए डिज़ाइन किया है"),(12,14.3,"जो लोग फाइनेंशियली वीक होते हैं"),(14.4,17.6,"और उनके पास सहारा नहीं होता")]
POP=[9.2]                                                 # like/follow icons, 4 seconds each
CROP_X="330"                                              # left edge of the square crop; over time: "if(lt(t,60),440,220)"
TITLE="राशन किट"
SITE="yourwebsite.in"
HANDLE="Instagram: @yourhandle"
CONTACT=""                                                # optional extra line on the end card
OFFER=""                                                  # optional extra line on the end card
APPEAL=["कुछ लोग माँग नहीं पाते,","बस इंतज़ार करते हैं।","आपका साथ उनके घर तक","उम्मीद पहुँचा सकता है।"]
JOIN="हमसे जुड़ें, मदद का हिस्सा बनें"
```

## 05_Tools/long-video-builder/build.py

<!-- file: 05_Tools/long-video-builder/build.py -->
```python
"""python build.py wide|tall|short [--preview]"""
import os,sys,subprocess,wave,json,importlib,numpy as np
from pathlib import Path
sys.stdout.reconfigure(encoding="utf-8")
FF=os.environ.get("VIDEO_ROOT","D:/Video-Project")+"/05_Tools/ffmpeg/ffmpeg.exe"
LOGO="logo.png"
fmt=sys.argv[1]; prev="--preview" in sys.argv
import data; D=data
keep=D.SHORT if fmt=="short" else D.FULL
AP=5.5; END=AP+6.0; W,H=(1920,1080) if fmt=="wide" else (1080,1920)
keep=[(round(a*30)/30,round(b*30)/30) for a,b in keep]
off=[];t=0
for a,b in keep: off.append(t); t+=b-a
body=t; total=body+END
def mp(x):
    for (a,b),o in zip(keep,off):
        if a-1e-6<=x<=b+1e-6: return o+x-a
    return None
def spans(a,b):
    r=[]
    for (p,q),o in zip(keep,off):
        s,e=max(a,p),min(b,q)
        if e-s>0.12:
            s,e=o+s-p,o+e-p
            if r and s-r[-1][1]<0.05:r[-1][1]=e
            else:r.append([s,e])
    return r
def ts(x): x=max(0,x);c=round(x*100);return f"{c//360000}:{c//6000%60:02d}:{c//100%60:02d}.{c%100:02d}"
# ---------- audio
w=wave.open("dn/o.wav");v=np.frombuffer(w.readframes(w.getnframes()),np.int16).astype(np.float32)/32768
SR=48000;f=int(.012*SR);parts=[]
for a,b in keep:
    x=v[round(a*SR):round(b*SR)].copy();r=np.linspace(0,1,f);x[:f]*=r;x[-f:]*=r[::-1];parts.append(x)
x=np.concatenate(parts+[np.zeros(int(END*SR),np.float32)])
def wr(p,x):
    with wave.open(p,"wb") as o:o.setnchannels(1);o.setsampwidth(2);o.setframerate(SR);o.writeframes((np.clip(x,-1,1)*32767).astype(np.int16).tobytes())
wr(f"{fmt}_voice.wav",x)
# ---------- ass
def box(x,y,w,h,r,col,s,e,layer=1,fad=""):
    p=f"m {r} 0 l {w-r} 0 b {w} 0 {w} 0 {w} {r} l {w} {h-r} b {w} {h} {w} {h} {w-r} {h} l {r} {h} b 0 {h} 0 {h} 0 {h-r} l 0 {r} b 0 0 0 0 {r} 0"
    return f"Dialogue: {layer},{ts(s)},{ts(e)},T,,0,0,0,,{{\\an7\\pos({x},{y})\\bord0\\shad0\\1c&H{col}&{fad}\\p1}}{p}"
def txt(x,y,size,col,s,e,t,an=7,layer=3,fad="",b=1):
    return f"Dialogue: {layer},{ts(s)},{ts(e)},T,,0,0,0,,{{\\an{an}\\pos({x},{y})\\fs{size}\\b{b}\\bord0\\shad0\\1c&H{col}&{fad}}}{t}"
NAVY="331B14";ORANGE="1E9DFB";WHITE="FFFFFF"
wide=fmt=="wide"
L=["[Script Info]","ScriptType: v4.00+",f"PlayResX: {W}",f"PlayResY: {H}","WrapStyle: 2","ScaledBorderAndShadow: yes","","[V4+ Styles]",
"Format: Name,Fontname,Fontsize,PrimaryColour,SecondaryColour,OutlineColour,BackColour,Bold,Italic,Underline,StrikeOut,ScaleX,ScaleY,Spacing,Angle,BorderStyle,Outline,Shadow,Alignment,MarginL,MarginR,MarginV,Encoding",
"Style: T,Nirmala UI,50,&H00FFFFFF,&H00FFFFFF,&H00000000,&H80000000,-1,0,0,0,100,100,0,0,1,0,0,7,0,0,0,1",
(f"Style: S,Nirmala UI,58,&H00FFFFFF,&H00FFFFFF,&H00101010,&H90000000,-1,0,0,0,100,100,0,0,1,4,2,2,96,96,60,1" if wide else
 f"Style: S,Nirmala UI,68,&H00FFFFFF,&H00FFFFFF,&H00101010,&H90000000,-1,0,0,0,100,100,0,0,1,3,0,8,54,54,1444,1"),
"","[Events]","Format: Layer,Start,End,Style,Name,MarginL,MarginR,MarginV,Effect,Text"]
if not wide:
    L.append(txt(1050,78,60,ORANGE,0,body,D.TITLE,9)); L.append(txt(1050,150,34,WHITE,0,body,D.SITE,9,b=0))
cx,cy=(1304,172) if wide else (30,280)
def card(s,e,name,sub,n):
    fd="\\fad(180,120)"; cw=520
    if not wide:
        L.append(box(30,222,1020,104,20,ORANGE,s,e,1,fd)); L.append(txt(58,274,54 if len(name)<18 else 46,NAVY,s,e,name,4,fad=fd)); L.append(txt(900 if n else 1022,274,38,NAVY,s,e,sub,6,fad=fd))
        if n: L.append(box(922,240,108,68,16,NAVY,s,e,2,fd)); L.append(txt(976,274,38,WHITE,s,e,n,5,fad=fd))
        return
    L.append(box(cx,cy,cw,132,20,ORANGE,s,e,1,fd)); L.append(txt(cx+26,cy+4,50 if len(name)<18 else 40,NAVY,s,e,name,fad=fd)); L.append(txt(cx+26,cy+74,36,NAVY,s,e,sub,fad=fd))
    if n: L.append(box(cx+cw-122,cy+32,104,68,16,NAVY,s,e,2,fd)); L.append(txt(cx+cw-70,cy+66,38,WHITE,s,e,n,5,fad=fd))
for a,b,name,sub,n in D.CARDS:
    for s,e in spans(a,b)[:]: 
        if e-s>=0.9: card(s,e,name,sub,n)
hook=D.HOOK_SHORT if fmt=="short" else D.HOOK
hy=172 if wide else 280
if not wide: L.append(box(30,222,1020,104,20,ORANGE,0,4.2,1)); L.append(txt(540,274,50,NAVY,0,4.2," ".join(hook),5)); hook=[]
else: L.append(box(cx,hy,520,150,22,ORANGE,0.0,4.2,1))
for i,h in enumerate(hook): L.append(txt(cx+28,hy+8+i*66,54,NAVY,0.0,4.2,h))
srt=[];warn=[]
lim=42 if wide else 25
subs=[]
for a,b,t in D.SUBS:
    sp=spans(a,b)
    if sp and sum(e-s for s,e in sp)>0.6*(b-a): subs.append([sp[0][0],sp[-1][1],t])
for i,(s,e,t) in enumerate(subs):
    nx=subs[i+1][0] if i+1<len(subs) else body
    e=min(max(e,s+1.0),nx-0.04) if nx>s+.3 else e
    if nx-e<0.5:e=nx-0.04
    words=t.split();lines=[""]
    if len(t)<=lim: lines=[t]
    else:
        k=min(range(1,len(words)),key=lambda j:(max(len(" ".join(words[:j])),len(" ".join(words[j:]))) ))
        lines=[" ".join(words[:k])," ".join(words[k:])]
        if max(map(len,lines))>lim and not wide:
            best=min(((j,k) for j in range(1,len(words)-1) for k in range(j+1,len(words))),key=lambda q:max(len(" ".join(words[:q[0]])),len(" ".join(words[q[0]:q[1]])),len(" ".join(words[q[1]:]))),default=None)
            if best: lines=[" ".join(words[:best[0]])," ".join(words[best[0]:best[1]])," ".join(words[best[1]:])]
    if len(t)/(e-s)>22: warn.append(f"{s:.1f}: {len(t)/(e-s):.0f} cps {t}")
    if max(map(len,lines))>lim+2: warn.append(f"{s:.1f}: लंबी लाइन {max(map(len,lines))} {t}")
    L.append(f"Dialogue: 5,{ts(s)},{ts(e)},S,,0,0,0,,"+"\\N".join(lines))
    c=lambda z:f"{int(z//3600):02d}:{int(z//60%60):02d}:{int(z%60):02d},{int(round(z%1*1000))%1000:03d}"
    srt.append(f"{i+1}\n{c(s)} --> {c(e)}\n"+"\n".join(lines)+"\n")
# end card
s,e=body,body+AP; mid=W//2
L.append(box(0,0,W,H,0,NAVY,s,e,6,"\\1a&H26&"))
ya=300 if wide else 560
for k,(line,col,at) in enumerate([(D.APPEAL[0],WHITE,0),(D.APPEAL[1],WHITE,0),(D.APPEAL[2],ORANGE,1.6),(D.APPEAL[3],ORANGE,1.6)]):
    L.append(txt(mid,ya+k*112+(50 if k>1 else 0),82,col,s+at,e,line,8,9,"\\fad(400,0)"))
s,e=body+AP,total; y0=60 if wide else 330
L.append(box(0,0,W,H,0,NAVY,s,e,6)); L.append(box(mid-330,y0,660,230,30,WHITE,s,e,7))
fd="\\fad(200,0)"; yb=y0+(480 if wide else 520)
L+=[txt(mid,y0+262,80,WHITE,s,e,D.JOIN,8,9,fd) if wide else txt(mid,y0+275,80,WHITE,s,e,D.JOIN.replace(", ",",\\N"),8,9,fd),
 txt(mid,y0+385,42,"9FC8F5",s,e,D.HANDLE if wide else "",8,9,fd,0),
 box(mid-330,yb+165,660,100,30,ORANGE,s,e,8,fd),txt(mid,yb+215,56,NAVY,s,e,D.SITE,5,9,fd),txt(mid,yb+285,46,WHITE,s,e,D.CONTACT,8,9,fd),
 txt(mid,yb+360,42,"9FC8F5",s,e,D.OFFER,8,9,fd,0)]
if not wide: L.append(txt(mid,yb+440,38,WHITE,s,e,D.HANDLE,8,9,fd,0))
Path(f"{fmt}.ass").write_text("\n".join(L)+"\n",encoding="utf-8-sig"); Path(f"{fmt}.srt").write_text("\n".join(srt),encoding="utf-8")
print(f"{fmt}: body {body:.1f}s total {total:.1f}s subs {len(subs)}");print("\n".join(warn))
if "--plan" in sys.argv: sys.exit()
# ---------- video
sel="+".join(f"between(n,{round(a*30)},{round(b*30)-1})" for a,b in keep)
Z="1"
for a,b,z in (D.ZOOM):
    for s2,e2 in spans(a,b): Z=f"if(between(on,{round(s2*30)},{round(e2*30)-1}),{z},{Z})"
if wide:
    base=f"[0:v]select='{sel}',setpts=N/30/TB,zoompan=z='{Z}':x='(iw-iw/zoom)*0.55':y='0':d=1:s=1920x1080:fps=30[b]"
    lg="[1:v]scale=214:-1[l0]"; plate="drawbox=x=1562:y=54:w=262:h=94:color=white:t=fill"; lp="1586:54+(94-h)/2"
else:
    X=D.CROP_X
    base=f"[0:v]crop=1080:1080:x='{X}':y=0,select='{sel}',setpts=N/30/TB,zoompan=z='{Z}':x='(iw-iw/zoom)*0.5':y='0':d=1:s=1080x1080:fps=30,pad=1080:1920:0:345:color=0x141B33[b]"
    lg="[1:v]scale=300:-1[l0]"; plate="drawbox=x=30:y=76:w=340:h=126:color=white:t=fill"; lp="50:76+(126-h)/2"
n=round(body*30); m=round((body+AP)*30); k='wide' if wide else 'tall'
pops=[q for q in (mp(x) for x in D.POP) if q is not None]; pe='+'.join(f'between(t,{q:.2f},{q+4:.2f})' for q in pops); print('pop',pops)
px=1824 if wide else 540
fc=f"{base};{lg};[b]{plate},tpad=stop_mode=clone:stop_duration={END},setpts=N/30/TB[p];[p][l0]overlay={lp}[q];[q]ass={fmt}.ass[r];[2:v]scale=560:-1[l1];[r][l1]overlay=(W-w)/2:{y0}+(230-h)/2:enable='gte(n,{m})'[u];[u][3:v]overlay={'W-96-w:172' if wide else '(W-w)/2:226'}:enable='{pe}'[z];[z][4:v]overlay=(W-w)/2:{yb}:enable='gte(n,{m+12})',format=yuv420p[o]"
out=f"{fmt}_silent.mp4"
subprocess.run([FF,"-v","error","-y","-i","mezz.mp4","-i",LOGO,"-i",LOGO,"-i",f"pop_{k}.png","-i",f"end_{k}.png","-filter_complex",fc,"-map","[o]","-frames:v",str(n+round(END*30)),"-r","30","-c:v","libx264","-profile:v","high","-preset","ultrafast" if prev else "fast","-crf","19","-maxrate","10M","-bufsize","20M","-color_primaries","bt709","-color_trc","bt709","-colorspace","bt709","-color_range","tv","-movflags","+faststart",out],check=True)
print("video ok",out)
```

## 05_Tools/reel-builder/reel.py

<!-- file: 05_Tools/reel-builder/reel.py -->
```python
import subprocess,os
from concurrent.futures import ThreadPoolExecutor
P=os.environ.get('VIDEO_ROOT','D:/Video-Project');FF=P+'/05_Tools/ffmpeg/ffmpeg.exe'
V='source.mov'                      # your clip (made for 1920x1080)
PH='photo.jpg';LOGO='logo.png'     # closing photo (1080 px or larger), transparent logo
TAGLINE='Your tagline';SITE='yourwebsite.in'
HDR=True                           # False for normal (non-HDR) footage
TM="zscale=t=linear:npl=300,format=gbrpf32le,zscale=p=bt709,tonemap=mobius:desat=0,zscale=t=bt709:m=bt709:r=tv,format=yuv420p"
if not HDR: TM='format=yuv420p'
# each shot: start second, beats, crop x, text. The last one (None) uses the photo.
C=[(132.1,4,'190','इस थैले में क्या है?'),(135.0,3,'190','तेल'),(144.6,3,'190','चाय पत्ती'),(156.6,3,'190','काला चना'),(168.6,3,'190','5 तरह की दालें'),(193.2,3,'190','सर्फ़'),(257.2,3,'190','चावल'),(264.2,4,'150','और आटा'),(280.8,4,"'250+390*min(t/1.9,1)'",'18 ज़रूरी चीज़ें'),(None,4,'','यह किट मुफ़्त है')]
b=60/115;   # 115 = beats per minute of the music; TOTAL frames / 30 = seconds; the end card fills what is left after the last shot
TOTAL=600;K=len(C)
cut=[0];n=0
for c in C: n+=c[1];cut.append(round(n*b*30))
cut.append(TOTAL);assert TOTAL-cut[K]>=45,'end card too short: raise TOTAL or remove beats'
def run(a):
  r=subprocess.run([FF,'-v','error','-y',*a],capture_output=True,text=True,encoding='utf8')
  assert r.returncode==0,r.stderr[-800:]
frame="color=white:s=1080x1920:r=30[b];[1:v]scale=300:-1[l];[b][p]overlay=0:600:shortest=1[c];[c]drawbox=0:588:1080:12:0xF28C13:fill,drawbox=0:1680:1080:12:0xF28C13:fill[d];[d][l]overlay=(W-w)/2:130,format=yuv420p,setsar=1[v]"
def seg(i):
  N=cut[i+1]-cut[i]
  enc=['-map','[v]','-frames:v',str(N),'-r','30','-an','-c:v','libx264','-crf','12','-preset','veryfast',f'g{i:02d}.mp4']
  if i==K: return run(['-f','lavfi','-i','color=white:s=1080x1920:r=30','-i',LOGO,'-filter_complex','[1]scale=720:-1[l];[0][l]overlay=(W-w)/2:560,format=yuv420p,setsar=1[v]',*enc])
  t,_,x,_=C[i]
  if t is None: return run(['-i',PH,'-i',LOGO,'-filter_complex',f"[0:v]crop='min(iw,ih)':'min(iw,ih)',format=gbrp,scale=2160:2160:out_range=tv:out_color_matrix=bt709,format=yuv420p,zoompan=z='1+0.10*on/{N}':x='iw/2-iw/zoom/2':y='ih-ih/zoom':d={N}:s=1080x1080:fps=30[p];"+frame,*enc])
  run(['-ss',str(t),'-t',str(N/30+.3),'-i',V,'-i',LOGO,'-filter_complex',f"[0:v]fps=30,crop=1080:1080:{x}:0,{TM},scale=1620:1620,zoompan=z='1+0.05*on/{N}':x='iw/2-iw/zoom/2':y='ih/2-ih/zoom/2':d=1:s=1080x1080:fps=30[p];"+frame,*enc])
with ThreadPoolExecutor(4) as e: list(e.map(seg,range(K+1)))
def ts(f): return f'0:00:{f/30:05.2f}'
A=['[Script Info]','ScriptType: v4.00+','PlayResX: 1080','PlayResY: 1920','[V4+ Styles]','Format: Name,Fontname,Fontsize,PrimaryColour,SecondaryColour,OutlineColour,BackColour,Bold,Italic,Underline,StrikeOut,ScaleX,ScaleY,Spacing,Angle,BorderStyle,Outline,Shadow,Alignment,MarginL,MarginR,MarginV,Encoding']
for n_,f,s,c,B,I in [('H','Nirmala UI',124,'&H00201A14',-1,0),('E','Georgia',58,'&H00333333',0,-1),('U','Arial',60,'&H00104CC8',-1,0)]: A.append(f'Style: {n_},{f},{s},{c},&H0,&H00FFFFFF,&H0,{B},{I},0,0,100,100,0,0,1,0,0,5,40,40,0,1')
A+=['[Events]','Format: Layer,Start,End,Style,Name,MarginL,MarginR,MarginV,Effect,Text']
pop=r'\fscx80\fscy80\t(0,130,\fscx100\fscy100)'
for i,c in enumerate(C): A.append(f"Dialogue: 0,{ts(cut[i])},{ts(cut[i+1])},H,,0,0,0,,{{\\pos(540,430){'' if i==0 else pop}}}{c[3]}")
for st,y,t in [('H',1010,'आप भी साथ जुड़ें'),('E',1160,TAGLINE),('U',1270,SITE)]: A.append(f'Dialogue: 0,{ts(cut[K])},{ts(TOTAL)},{st},,0,0,0,,{{\\pos(540,{y})}}{t}')
open('t.ass','w',encoding='utf8').write('\n'.join(A)+'\n')
open('l.txt','w').write(''.join(f"file 'g{i:02d}.mp4'\n" for i in range(K+1)))
run(['-f','concat','-i','l.txt','-vf','ass=t.ass,format=yuv420p','-frames:v',str(TOTAL),'-c:v','libx264','-profile:v','high','-preset','fast','-b:v','8M','-maxrate','12M','-bufsize','16M','-color_primaries','bt709','-color_trc','bt709','-colorspace','bt709','-movflags','+faststart','silent.mp4'])
sel='+'.join(f'eq(n,{(cut[i]+cut[i+1])//2})' for i in range(K+1))
run(['-i','silent.mp4','-vf',f"select='{sel}',scale=300:-2,tile=6x{K//6+1}",'-fps_mode','vfr','-frames:v','1','check.png'])
print([round(c/30,2) for c in cut])
```

## 05_Tools/reel-builder/photo_reel.sh

<!-- file: 05_Tools/reel-builder/photo_reel.sh -->
```bash
# Needs 1.jpg ... 5.jpg (square, 1080 px or larger) and logo.png in this folder. Makes silent.mp4 (18 s).
export PATH="$(cygpath -u "${VIDEO_ROOT:-D:/Video-Project}")/05_Tools/ffmpeg:$PATH"
seg(){ # number, zoom direction
 local z="1+0.08*on/96"; [ "$2" = out ] && z="1.08-0.08*on/96"
 ffmpeg -v error -y -i $1.jpg -i logo.png -filter_complex "[0:v]crop='min(iw,ih)':'min(iw,ih)',format=gbrp,scale=2160:2160:flags=lanczos:out_range=tv:out_color_matrix=bt709,format=yuv420p,zoompan=z='$z':x='iw/2-iw/zoom/2':y='ih/2-ih/zoom/2':d=96:s=1080x1080:fps=30[p];color=white:s=1080x1920:r=30:d=3.2[b];[1:v]scale=300:-1[l];[b][p]overlay=0:600:shortest=1[c];[c]drawbox=0:588:1080:12:0xF28C13:fill,drawbox=0:1680:1080:12:0xF28C13:fill[d];[d][l]overlay=(W-w)/2:140,format=yuv420p,setsar=1[v]" -map "[v]" -frames:v 96 -r 30 -c:v libx264 -crf 12 -preset veryfast s$1.mp4; }
seg 1 in & seg 2 in & seg 3 out & wait
seg 4 in & seg 5 out &
ffmpeg -v error -y -f lavfi -i color=white:s=1080x1920:r=30:d=3.6 -i logo.png -filter_complex "[1]scale=720:-1[l];[0][l]overlay=(W-w)/2:560,format=yuv420p,setsar=1" -c:v libx264 -crf 12 -preset veryfast s6.mp4 & wait
cat > t.ass <<'E'
[Script Info]
ScriptType: v4.00+
PlayResX: 1080
PlayResY: 1920
[V4+ Styles]
Format: Name,Fontname,Fontsize,PrimaryColour,SecondaryColour,OutlineColour,BackColour,Bold,Italic,Underline,StrikeOut,ScaleX,ScaleY,Spacing,Angle,BorderStyle,Outline,Shadow,Alignment,MarginL,MarginR,MarginV,Encoding
Style: H,Nirmala UI,104,&H00201A14,&H0,&H00FFFFFF,&H0,-1,0,0,0,100,100,0,0,1,0,0,5,60,60,0,1
Style: E,Georgia,58,&H00333333,&H0,&H00FFFFFF,&H0,0,-1,0,0,100,100,0,0,1,0,0,5,60,60,0,1
Style: U,Arial,60,&H00104CC8,&H0,&H00FFFFFF,&H0,-1,0,0,0,100,100,0,0,1,0,0,5,60,60,0,1
[Events]
Format: Layer,Start,End,Style,Name,MarginL,MarginR,MarginV,Effect,Text
Dialogue: 0,0:00:00.00,0:00:02.95,H,,0,0,0,,{\pos(540,440)}एक थैला, एक परिवार
Dialogue: 0,0:00:03.10,0:00:05.90,H,,0,0,0,,{\pos(540,440)\fad(150,0)}Text of photo 2
Dialogue: 0,0:00:06.05,0:00:08.85,H,,0,0,0,,{\pos(540,440)\fad(150,0)}Text of photo 3
Dialogue: 0,0:00:09.00,0:00:11.80,H,,0,0,0,,{\pos(540,440)\fad(150,0)}Text of photo 4
Dialogue: 0,0:00:11.95,0:00:14.75,H,,0,0,0,,{\pos(540,440)\fad(150,0)}Text of photo 5
Dialogue: 0,0:00:15.00,0:00:19.00,H,,0,0,0,,{\pos(540,1010)\fad(200,0)}आप भी साथ जुड़ें
Dialogue: 0,0:00:15.00,0:00:19.00,E,,0,0,0,,{\pos(540,1150)\fad(200,0)}Your tagline
Dialogue: 0,0:00:15.00,0:00:19.00,U,,0,0,0,,{\pos(540,1260)\fad(200,0)}yourwebsite.in
E
ffmpeg -v error -y -i s1.mp4 -i s2.mp4 -i s3.mp4 -i s4.mp4 -i s5.mp4 -i s6.mp4 -filter_complex "[0][1]xfade=fade:duration=0.25:offset=2.95[a];[a][2]xfade=fade:duration=0.25:offset=5.9[b];[b][3]xfade=fade:duration=0.25:offset=8.85[c];[c][4]xfade=fade:duration=0.25:offset=11.8[d];[d][5]xfade=fade:duration=0.25:offset=14.75[e];[e]ass=t.ass,format=yuv420p[v]" -map "[v]" -c:v libx264 -profile:v high -preset fast -b:v 8M -maxrate 12M -bufsize 16M -r 30 -color_primaries bt709 -color_trc bt709 -colorspace bt709 -movflags +faststart silent.mp4
```

# Appendix B. What to ask the previous owner for

This file has the method and the code, but not the material:

- [ ] Logo as transparent PNG, brand colours, fonts, tagline, words to avoid
- [ ] Original footage and photos, with a note on who may be shown
- [ ] The music folder with `library.json` and licence proofs (or start your own)
- [ ] Current facts and figures, with the date they were checked
- [ ] Account names; access given through Meta Business Suite and YouTube roles, **never by sharing passwords**
- [ ] `meta_post.py`, only if you will post for the same accounts. For your own, create your own app and token
- [ ] Who gives the final yes, and for what

**If you work on Daan Foundation videos:** two sets of rules existed side by side on 27 December 2026, so ask the owner which applies to your job. The social posting plan says no prices and no phone numbers on social media and only Meta's own music. The video project allows outside music with a proper licence, and its first finished captions still contain a price and a phone number.

---

*Written on 27 December 2026 from the project's own files, work log and tools. Keep it alive: when something here turns out to be wrong, change it here.*
