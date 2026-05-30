#!/usr/bin/env python3
"""
Hellfire Marketing — Spinning Logo GIF
Rotates the full composited logo like a helicopter blade.
Output: logos/hellfire_spin.gif
"""
from PIL import Image
import os

FRAMES     = 24       # steps per full rotation (15° each)
FPS        = 18       # frames per second  → ~1.3 rotations/sec
SCALE      = 0.45     # scale down for GIF — keeps file under ~3MB
OUT        = 'logos/hellfire_spin.gif'

here = os.path.dirname(os.path.abspath(__file__))
os.chdir(here)

src = Image.open('logo.png').convert('RGBA')
w, h = src.size
nw, nh = int(w * SCALE), int(h * SCALE)
src = src.resize((nw, nh), Image.LANCZOS)

# Expand canvas so corners don't clip during rotation
diagonal = int((nw**2 + nh**2)**0.5) + 2
pad_w = (diagonal - nw) // 2
pad_h = (diagonal - nh) // 2

bg = Image.new('RGBA', (diagonal, diagonal), (0, 0, 0, 0))
bg.paste(src, (pad_w, pad_h))

frames = []
delay_ms = int(1000 / FPS)

for i in range(FRAMES):
    angle = (360 / FRAMES) * i
    rotated = bg.rotate(-angle, resample=Image.BICUBIC, expand=False)
    # Composite onto black background
    rgb = Image.new('RGB', rotated.size, (0, 0, 0))
    rgb.paste(rotated, mask=rotated.split()[3])
    # Quantize to 128 colors for smaller GIF
    frames.append(rgb.quantize(colors=128, method=Image.Quantize.MEDIANCUT))

frames[0].save(
    OUT,
    save_all=True,
    append_images=frames[1:],
    duration=delay_ms,
    loop=0,
    optimize=True,
    palette=Image.ADAPTIVE,
    colors=128
)

print(f'Saved: {OUT}  ({FRAMES} frames @ {FPS}fps)')
