"""Website photos (owner, D-104d / E-1227-C): the giver is never blurred, only receivers and children are.
Builds every website copy from the clean original: natural light/clarity, then the face masks, then one save per size.

  python blur-faces.py SRC OUT [open=1,2,y3]

SRC (private, never in git): git/<name>.jpg = clean originals, pre/ = photos-original.tgz unpacked, list147.txt = addresses to make.
Masks: x, y, rx, ry in a frame 1600 px wide. H = always hidden. ASK = hidden until the owner says who it is (numbers 1-8 =
reports/photo-dene-wale-2026-12-27/kaun-hai-1-se-8.jpg; y1-y10 = givers who may be under 18, umar-y1-se-y10.jpg).
Nothing here adds, removes or invents detail: no AI tools.
"""
import os,sys
import cv2,numpy as np
from PIL import Image

H={
'campaign-1':[(140,602,52,50),(230,565,36,50),(38,612,38,26),(4,618,8,16),(4,682,11,18),(28,745,42,48),(823,561,17,16),(820,592,14,15),(843,606,12,16),(806,642,10,17),(937,548,15,15),(1024,575,10,14),(1087,565,18,18),(1112,530,15,17),(1149,536,14,16),(1191,565,14,15),(1221,576,13,15),(1253,570,14,15),(1276,515,14,15),(1310,526,13,15),(1283,552,13,15)],
'campaign-2':[(97,478,22,28),(308,690,26,62),(365,655,30,48),(345,607,22,36),(863,356,11,13),(849,376,9,12),(878,355,9,10),(922,354,9,11),(916,375,9,11),(945,376,8,10),(986,342,8,10),(718,432,13,11),(850,412,8,10),(667,402,9,8)],
'campaign-3':[],'about-hero':[],
'hero-1':[(948,500,66,60),(1590,690,20,42)],
'hero-2':[(128,535,22,34),(130,506,22,14),(574,478,24,22),(733,476,22,20),(1274,895,24,58),(1056,390,8,8),(1074,387,8,8),(1042,408,7,9),(1052,417,10,7),(1080,405,9,9),(1100,411,9,9),(1115,391,9,9),(824,416,9,12),(542,425,12,42),(860,458,10,9)],
'food-distribution-ramadan':[(1060,400,36,32),(1243,350,34,48),(1300,368,42,62),(1478,480,48,84),(537,398,10,12),(363,468,10,14),(12,500,24,58),(716,331,8,7),(725,340,7,7)],
'impact-1':[(236,372,10,11),(254,380,10,9),(258,395,11,10),(271,393,10,11),(379,357,9,9),(362,377,10,11),(378,380,10,11),(400,371,8,11),(414,371,8,11),(376,405,10,10),(350,380,6,8)],
'impact-story-2':[(228,625,26,32),(830,546,17,18),(890,485,10,16),(925,565,26,36),(963,500,13,22),(1008,535,26,36),(1098,490,30,11),(1138,473,22,10),(1105,532,24,40),(1228,530,46,52),(1322,555,34,30),(1395,522,22,28),(1470,522,20,11),(1505,518,27,11),(1465,625,34,36),(668,583,9,18),(1540,512,16,12)],
'impact-story-3':[(1278,258,32,20)],
'news-3':[(918,605,52,55),(948,550,15,28),(1222,565,26,48),(1408,478,19,21),(1448,562,18,19),(1278,785,22,48),(1452,760,40,48),(1085,830,24,22),(1310,455,12,9),(1222,488,22,11),(1500,660,26,30)],
'rain':[(105,397,26,44),(740,343,20,25),(1295,340,42,48),(1148,410,24,44),(572,532,18,32)],
'aid-distribution-elderly':[(1082,140,72,95),(572,700,92,108)],
'impact-2':[(605,440,62,62),(572,268,26,26),(858,228,26,30),(1015,200,13,15),(880,187,14,14),(726,116,9,11),(706,160,8,10),(716,170,9,10),(926,165,8,8),(782,110,8,9),(792,114,9,9),(751,115,6,8),(749,130,7,8),(907,121,7,8),(846,112,7,7),(930,149,8,8),(712,148,8,9),(852,167,9,8),(449,61,8,8),(476,66,8,9)],
'news-2':[(748,364,94,24)],
'r27':[(1163,210,88,103)],
'extra-3':[(52,30,60,64),(282,58,54,64),(412,30,47,50),(495,22,40,40),(540,62,25,36),(566,85,19,26),(594,42,24,26),(687,48,21,24),(668,22,15,19),(715,33,9,13),(722,20,9,12),(736,15,8,9),(737,31,8,10),(742,46,8,11),(748,28,8,10),(700,40,8,12),(935,38,11,11),(1090,118,11,15),(1176,55,20,24)],
'extra-2':[(288,45,28,30),(318,157,26,26),(343,132,16,20),(465,128,18,28),(622,62,24,32),(738,295,20,30),(1088,218,16,28),(1134,325,42,52)],
'extra-5':[(162,332,42,28),(280,260,45,55),(332,185,25,25),(392,362,50,72),(455,300,35,30),(570,200,32,30),(612,288,34,28),(695,200,34,28),(512,330,24,36),(1162,150,26,30),(1195,210,38,42),(1332,210,28,33),(1075,337,62,42),(1430,212,26,36)],
'extra-6':[(270,210,38,48),(20,188,26,30),(138,320,30,40),(245,270,36,36),(95,445,70,56),(200,612,90,112),(638,332,48,62),(725,212,34,36),(795,175,26,26),(888,280,46,66),(995,280,44,54),(912,162,36,30),(1008,162,30,36),(762,512,36,56),(1138,138,36,36),(1188,120,26,26),(1305,188,30,36),(1380,188,34,40),(1470,200,44,64),(1350,270,46,40),(1562,155,36,30),(1395,612,76,46),(1362,420,50,50)],
'extra-7':[(288,288,56,36),(455,492,50,36),(708,238,26,33),(695,318,36,34),(732,420,42,36),(782,550,50,60),(825,270,26,30),(562,270,20,26),(930,315,42,34),(1038,240,40,50),(1025,390,36,32),(1008,508,46,36),(1155,250,26,30),(1175,390,46,60),(1282,305,40,50),(1400,430,40,66),(1508,295,40,55),(1562,430,42,40),(1330,538,56,36),(1245,575,30,60),(1200,625,76,115),(30,670,42,60),(1370,235,20,20),(1312,210,25,30)],
'ration-kit-front':[(95,570,56,46),(388,280,31,31),(358,362,38,36),(525,272,20,26),(492,450,36,31),(458,540,56,41),(608,335,36,36),(708,400,36,31),(658,512,56,41),(732,260,40,50),(842,230,26,30),(880,245,26,30),(970,275,40,45),(842,380,46,60),(892,362,26,40),(1025,388,46,50),(1155,250,40,50),(1180,380,36,56),(1295,392,46,30),(1425,425,60,41),(975,490,40,30),(905,575,41,55),(850,612,70,122),(1212,488,36,41),(1350,588,70,76),(1470,505,61,51),(915,252,14,16)],
'ck':[(368,250,45,55)],
}
ASK={
'hero-1':{'1':(1287,187,54,72)},'rain':{'2':(610,420,46,54),'3':(807,305,40,52)},'impact-story-2':{'4':(25,470,30,48),'y7':(625,472,32,38)},
'extra-5':{'5':(450,190,56,66)},'extra-6':{'6':(562,628,160,118),'7':(1045,538,70,72),'8':(1270,105,42,52)},
'campaign-1':{'y1':(566,437,82,92)},'campaign-2':{'y2':(505,298,54,68)},'campaign-3':{'y3':(850,190,82,106)},'about-hero':{'y4':(915,102,72,92)},
'hero-2':{'y5':(912,312,42,54)},'food-distribution-ramadan':{'y6':(645,325,46,54)},'impact-1':{'y8':(755,342,52,48)},
'impact-story-3':{'y9':(60,138,74,98)},'news-3':{'y10':(328,440,56,68)},
}
# faces of givers that a neighbour's mask must never touch
KEEP={'campaign-1':[(970,985,90,120),(498,435,16,60)],'campaign-2':[(796,410,50,78),(1108,675,72,88)],'hero-2':[(764,378,36,50)],'impact-1':[(470,362,42,62)],'news-3':[(682,495,42,62)],'food-distribution-ramadan':[(455,380,45,60),(1062,600,52,62)]}
ALIAS={'news-1':'campaign-3','iftaar-distribution':'hero-2','impact-story-1':'impact-1','extra-1':'extra-2','team':'impact-story-2','community-queue':'impact-2','hero-p-ramadan-iftar':'hero-2','hero-p-iftar-kit':'impact-story-3','hero-p-fitrana-kit':'aid-distribution-elderly','hero-p-community-kitchen':'food-distribution-ramadan','hero-r27':'r27','hero-p-ck-handover':'ck','community-kitchen-rain-queue':'rain'}
# per photo: shadow lift, black point, white point (percentiles), extra midtone, colour, noise strength, warmth correction
G={
'campaign-1':(.12,.3,99.8,1.0,1.03,0,0),'campaign-2':(.16,.3,99.8,1.0,1.04,0,0),'campaign-3':(.10,.2,99.7,1.04,1.02,0,0),'about-hero':(.08,.2,99.7,1.02,1.02,0,0),
'hero-1':(.10,.3,99.6,1.05,1.05,0,0),'hero-2':(.20,.3,99.8,1.02,1.03,0,0),'food-distribution-ramadan':(.10,.4,99.8,1.0,1.03,0,0),'impact-1':(.18,.3,99.8,1.04,1.04,0,0),
'impact-story-2':(.12,.3,99.8,1.02,1.03,0,0),'impact-story-3':(.12,.2,99.6,1.06,1.03,0,0),'news-3':(.12,.3,99.8,1.0,1.03,0,0),'rain':(.16,.3,99.7,1.05,1.03,4,0),
'aid-distribution-elderly':(.10,.3,99.7,1.04,1.02,0,0),'impact-2':(.12,.3,99.8,1.02,1.03,0,0),'news-2':(.06,.2,99.7,1.03,1.0,0,0),'r27':None,
'extra-2':(.10,.6,99.7,1.02,1.05,3,0),'extra-3':(.10,.6,99.8,1.0,1.05,3,0),'extra-5':(.10,.8,99.8,1.0,1.06,3,0),'extra-6':(.10,.8,99.9,.98,1.06,3,0),'extra-7':(.10,.8,99.9,.98,1.06,3,0),'ration-kit-front':(.10,.8,99.9,.96,1.07,3,0),
'ck':(.12,.3,99.6,1.05,1.03,3,0),
}

def source(src,k):
    if k=='r27': f='git/hero-r27-1536.webp'
    elif k=='rain': f='pre/wp-content/uploads/2026/12/community-kitchen-rain-queue.webp'
    elif k=='ck': f='pre/images/hero-p-ck-handover.webp'
    else: f=f'git/{k}.jpg'
    return Image.open(os.path.join(src,f)).convert('RGB')

def grade(im,k):
    if not G[k]: return im
    sh,b,w,gm,col,dn,_=G[k]
    a=cv2.cvtColor(np.asarray(im),cv2.COLOR_RGB2BGR)
    if dn: a=cv2.fastNlMeansDenoisingColored(a,None,dn,dn+2,5,15)
    L,A,B=cv2.split(cv2.cvtColor(a.astype(np.float32)/255,cv2.COLOR_BGR2LAB)); L/=100
    lo,hi=np.percentile(L,b),np.percentile(L,w); lo=min(lo,.10); hi=max(hi,.90)
    L=np.clip((L-lo*.85)/(hi-lo*.85),0,1)
    r=max(8,im.width//60); m=cv2.GaussianBlur(L,(0,0),r); m=.5*m+.5*cv2.bilateralFilter(L,9,.15,7)
    L=L+sh*np.clip(1-m/.5,0,1)*L*(1-L)*2.2          # open the shadows only
    L=np.clip(L,0,1)**(1/gm)
    L=np.clip(L+.10*(L-cv2.GaussianBlur(L,(0,0),im.width/90)),0,1)  # gentle clarity
    A*=col;B*=col
    o=cv2.cvtColor(cv2.merge([L*100,A,B]),cv2.COLOR_LAB2BGR)
    return Image.fromarray(cv2.cvtColor((np.clip(o,0,1)*255+.5).astype(np.uint8),cv2.COLOR_BGR2RGB))

def mask(im,boxes,keep):
    a=np.asarray(im).astype(np.float32); s=im.width/1600; hh,ww=a.shape[:2]; yy,xx=np.mgrid[0:hh,0:ww].astype(np.float32)
    guard=np.ones((hh,ww),np.float32)
    for x,y,rx,ry in keep:
        d=((xx-x*s)/(rx*s))**2+((yy-y*s)/(ry*s))**2; guard*=np.clip((d-1)/.15,0,1)
    for x,y,rx,ry in boxes:
        x,y,rx,ry=x*s,y*s,max(rx*s,3),max(ry*s,3); p=int(max(rx,ry)*1.5)+2
        x0,x1,y0,y1=max(0,int(x-rx-p)),min(ww,int(x+rx+p)),max(0,int(y-ry-p)),min(hh,int(y+ry+p)); r=a[y0:y1,x0:x1]
        n=max(3,round(2*min(rx,ry)/4.5)); lo=cv2.resize(r,(max(1,(x1-x0)//n),max(1,(y1-y0)//n)),interpolation=cv2.INTER_AREA)
        lo=cv2.GaussianBlur(cv2.resize(lo,(x1-x0,y1-y0),interpolation=cv2.INTER_CUBIC),(0,0),max(1,min(rx,ry)*.34))
        d=np.sqrt(((xx[y0:y1,x0:x1]-x)/rx)**2+((yy[y0:y1,x0:x1]-y)/ry)**2)
        m=np.clip((1.12-d)/.2,0,1); m=(m*m*(3-2*m)*guard[y0:y1,x0:x1])[...,None]
        a[y0:y1,x0:x1]=r*(1-m)+lo*m
    return Image.fromarray(np.clip(a+.5,0,255).astype(np.uint8))

def sized(m,w,h=None):
    h=h or round(m.height*w/m.width)
    if abs(m.width/m.height-w/h)>.02:   # square thumbnail: same centre crop as WordPress
        c=min(m.width,int(m.height*w/h)); x=(m.width-c)//2; m=m.crop((x,0,x+c,m.height))
    if m.size==(w,h): return m
    o=cv2.resize(np.asarray(m),(w,h),interpolation=cv2.INTER_AREA).astype(np.float32); k=.35 if m.width/w>1.05 else .15
    return Image.fromarray(np.clip(o+k*(o-cv2.GaussianBlur(o,(0,0),.8))+.5,0,255).astype(np.uint8))

def master(src,k,opened=()):
    im=grade(source(src,k),k)
    if im.width>1600: im=sized(im,1600)
    return mask(im,H[k]+[b for n,b in ASK.get(k,{}).items() if n not in opened],KEEP.get(k,[]))

def key(name):
    import re
    b=re.sub(r'(\.jpg|\.webp)+$','',os.path.basename(name)); b=re.sub(r'-\d+x\d+$','',b); c=re.sub(r'-(480|640|768|1024|1536)$','',b)
    return ALIAS.get(b) or ALIAS.get(c) or (b if b in H else c)

if __name__=='__main__':
    src,out=sys.argv[1:3]; opened=set(sys.argv[3].split('=')[1].split(',')) if len(sys.argv)>3 else set()
    only=set(os.environ.get('ONLY','').split(',')) - {''}
    M={};saved={}
    for rel in open(os.path.join(src,'list147.txt')).read().split():
        k=key(rel)
        if only and k not in only: continue
        if k not in M: M[k]=master(src,k,opened)
        live=Image.open(os.path.join(src,'live',rel)).size; w,h=live
        jpg=rel.endswith(('.jpg','.jpg.webp')) or os.path.basename(rel)=='community-queue.webp'
        if jpg and w<M[k].width: w,h=M[k].size
        jobs=[(rel,(w,h))]
        if '/fb/' in rel and rel.endswith('.jpg'): jobs+=[(rel[:-4]+f'-{v}.webp',(v,round(v*M[k].height/M[k].width))) for v in(480,800,1200)]
        for r,z in jobs:
            f=os.path.join(out,r); os.makedirs(os.path.dirname(f),exist_ok=True); cap=1.14*os.path.getsize(os.path.join(src,'live',r)) if '/hero-' in r and r.endswith('.webp') and not r.endswith('.jpg.webp') and r==rel else 0; c=(k,z,r.endswith('.jpg'),cap)
            if c in saved: open(f,'wb').write(open(saved[c],'rb').read()); continue
            i=sized(M[k],*z)
            i.save(f,**({'quality':88,'progressive':True,'optimize':True} if r.endswith('.jpg') else {'quality':84,'method':5})); saved[c]=f
            q=84
            while cap and os.path.getsize(f)>cap and q>60: q-=3; i.save(f,quality=q,method=5)   # first photo of a page: phones must not get a heavier file
            if cap and q<84: print(r,'q',q)
    for k,m in M.items(): os.makedirs(os.path.join(out,'_master'),exist_ok=True); m.save(os.path.join(out,'_master',k+'.png'),compress_level=1)
