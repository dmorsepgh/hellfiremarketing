#!/usr/bin/env python3
"""
Hellfire Marketing Hero Logo Builder
Tweak any variable below and run to regenerate logo.png

Usage: python3 build_logo.py
"""
from PIL import Image, ImageDraw, ImageFont, ImageFilter
import os, shutil

# ── SOURCE ──────────────────────────────────────────────────────
SRC   = 'logos/dmpgh_Hellfire_Marketing_logo_design_devil_horns_subtly_integ_9677b3db-a4ee-4383-a1e0-fd66e5b57cdc_1.png'

# ── MAIN TEXT ───────────────────────────────────────────────────
LEFT_TEXT   = 'HELLFIRE'
RIGHT_TEXT  = 'MARKETING'
FONT_SIZE_RATIO  = 9       # h // this value
WORD_GAP    = 130          # px from center to each word

# 3D shadow depth & colors (fire behind letters)
DEPTH       = 12
SHADOW_TOP  = (255, 100, 0)   # brightest shadow layer
SHADOW_BOT  = (120,   0, 0)   # deepest shadow layer
FACE_COLOR  = (0, 0, 0, 255)  # letter face
OUTLINE_CLR = (255, 140, 0, 255)  # orange outline around face
OUTLINE_PX  = 2               # outline thickness in pixels

# ── RAM HEAD OVERLAY ────────────────────────────────────────────
RAM_OPACITY = 190              # 0=invisible, 255=fully opaque (was 190)
RAM_ELLIPSE = (0.38, 0.10, 0.62, 0.90)  # (x1%, y1%, x2%, y2%) of image
RAM_BLUR    = 25               # feather radius

# ── TAGLINE ─────────────────────────────────────────────────────
TAGLINE_TEXT  = 'UNDERGROUND MARKETING & MEDIA'
TAGLINE_SIZE_RATIO = 28        # h // this value (smaller = bigger font)
TAGLINE_COLOR = (220, 80, 0, 255)
TAGLINE_SHADOW = (80, 20, 0, 200)
TAGLINE_Y_OFFSET = 0           # positive = lower, negative = higher

# ── OUTPUT ──────────────────────────────────────────────────────
OUT_WORKING = 'logos/hellfire_marketing_hero.png'
OUT_LIVE    = 'logo.png'

# ────────────────────────────────────────────────────────────────

here = os.path.dirname(os.path.abspath(__file__))
os.chdir(here)

original = Image.open(SRC).convert('RGBA')
w, h = original.size

text_layer = original.copy()
draw = ImageDraw.Draw(text_layer)

font_size = h // FONT_SIZE_RATIO
font = None
for fp in ['/System/Library/Fonts/Supplemental/Impact.ttf', '/System/Library/Fonts/Helvetica.ttc']:
    if os.path.exists(fp):
        try: font = ImageFont.truetype(fp, font_size, index=0); break
        except: pass

def draw_3d_text(draw, text, x, y, font):
    for i in range(DEPTH, 0, -1):
        ratio = i / DEPTH
        r = int(SHADOW_TOP[0] * ratio + SHADOW_BOT[0] * (1-ratio))
        g = int(SHADOW_TOP[1] * ratio)
        draw.text((x+i, y+i), text, font=font, fill=(r, g, 0, 240))
    for ox, oy in [(-OUTLINE_PX,0),(OUTLINE_PX,0),(0,-OUTLINE_PX),(0,OUTLINE_PX),
                   (-OUTLINE_PX,-OUTLINE_PX),(OUTLINE_PX,-OUTLINE_PX),
                   (-OUTLINE_PX,OUTLINE_PX),(OUTLINE_PX,OUTLINE_PX)]:
        draw.text((x+ox, y+oy), text, font=font, fill=OUTLINE_CLR)
    draw.text((x, y), text, font=font, fill=FACE_COLOR)

cx = w // 2
lb = draw.textbbox((0,0), LEFT_TEXT, font=font)
lw, lh = lb[2]-lb[0], lb[3]-lb[1]
draw_3d_text(draw, LEFT_TEXT, cx - lw - WORD_GAP, (h-lh)//2, font)

rb = draw.textbbox((0,0), RIGHT_TEXT, font=font)
rw, rh = rb[2]-rb[0], rb[3]-rb[1]
draw_3d_text(draw, RIGHT_TEXT, cx + WORD_GAP, (h-rh)//2, font)

# Ram head overlay
mask = Image.new('L', (w,h), 0)
md = ImageDraw.Draw(mask)
md.ellipse([int(w*RAM_ELLIPSE[0]), int(h*RAM_ELLIPSE[1]),
            int(w*RAM_ELLIPSE[2]), int(h*RAM_ELLIPSE[3])], fill=RAM_OPACITY)
mask = mask.filter(ImageFilter.GaussianBlur(radius=RAM_BLUR))
result = text_layer.copy()
result.paste(original, (0,0), mask)

# Tagline
tf_size = h // TAGLINE_SIZE_RATIO
tf = ImageFont.truetype('/System/Library/Fonts/Supplemental/Impact.ttf', tf_size) if os.path.exists('/System/Library/Fonts/Supplemental/Impact.ttf') else font
td = ImageDraw.Draw(result)
tb = td.textbbox((0,0), TAGLINE_TEXT, font=tf)
tw, tth = tb[2]-tb[0], tb[3]-tb[1]
tx = (w - tw) // 2
ty = h - tth - 18 - (tth + 8) + TAGLINE_Y_OFFSET
td.text((tx+1, ty+1), TAGLINE_TEXT, font=tf, fill=TAGLINE_SHADOW)
td.text((tx, ty), TAGLINE_TEXT, font=tf, fill=TAGLINE_COLOR)

result.save(OUT_WORKING)
shutil.copy(OUT_WORKING, OUT_LIVE)
print(f'Saved: {OUT_WORKING}  +  {OUT_LIVE}')
