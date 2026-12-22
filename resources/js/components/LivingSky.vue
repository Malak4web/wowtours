<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { PALETTES } from '../data/palettes';
import { lang } from '../store/siteStore';

// A slowly flowing gradient (WebGL, CSS fallback) that a photo can melt into.
const props = defineProps({
  palette: { type: String, default: 'dawn' },
  images: { type: Array, default: () => [] },
  active: { type: Number, default: 0 },
});

const root = ref(null);
const canvas = ref(null);
const colors = computed(() => PALETTES[props.palette] || PALETTES.dawn);
const fallback = computed(() => {
  const [a, b, c, d] = colors.value;
  return { background: `linear-gradient(120deg, ${a}, ${b} 40%, ${c} 75%, ${d})` };
});

const VERT = 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}';
const FRAG = `
precision highp float;
uniform vec2 r; uniform vec2 m; uniform float t; uniform float mode; uniform vec3 c[5];
float hash(vec2 p){return fract(sin(dot(p,vec2(12.9898,78.233)))*43758.5453);}
void main(){
  vec2 uv=gl_FragCoord.xy/r;
  float side=uv.x;
  if(mode>.5) side=1.-uv.x;
  if(mode>2.5) side=uv.y;
  vec2 p=(uv-.5)*vec2(min(r.x/r.y,2.2),1.)*2.+(m-.5)*.35;
  float T=t*.24;
  for(int i=1;i<5;i++){
    float f=float(i);
    p.x+=.55/f*cos(f*1.7*p.y+T*1.3+f*1.1);
    p.y+=.50/f*sin(f*1.5*p.x+T+f*2.3);
  }
  float a=.5+.5*sin(p.x*1.5+T);
  float b=.5+.5*sin(p.y*1.7-T*.8+1.);
  float d=.5+.5*sin((p.x+p.y)*1.1+T*.6+2.);
  vec3 col=mix(c[1],c[2],smoothstep(.12,.88,a));
  col=mix(col,c[3],smoothstep(.4,1.,b)*mix(.25,1.,side));
  col=mix(col,c[0],smoothstep(.45,1.,d)*.8);
  col=mix(col,c[4],smoothstep(.55,1.,a*b*1.2)*smoothstep(.45,.95,side));
  col=mix(col,c[0],(1.-smoothstep(0.,.8,side))*.5);
  gl_FragColor=vec4(col+(hash(gl_FragCoord.xy)-.5)/180.,1.);
}`;

const toRgb = (hex) => [1, 3, 5].map((i) => parseInt(hex.slice(i, i + 2), 16) / 255);
const flat = () => colors.value.flatMap(toRgb);

let gl, u, raf, resizeObs, viewObs;
let onScreen = false;
let last = 0;
let clock = Math.random() * 40;
let current = flat();
const mouse = [0.5, 0.5];
const mouseTo = [0.5, 0.5];
const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Which side the text is on: 0 left, 1 right, 3 below the photo (phones).
let narrow = false;
const mode = () => (narrow ? 3 : lang.value === 'ar' ? 1 : 0);

const draw = () => {
  gl.uniform2f(u.r, canvas.value.width, canvas.value.height);
  gl.uniform2f(u.m, mouse[0], mouse[1]);
  gl.uniform1f(u.t, clock);
  gl.uniform1f(u.mode, mode());
  gl.uniform3fv(u.c, current);
  gl.drawArrays(gl.TRIANGLES, 0, 3);
};

const frame = (now) => {
  raf = requestAnimationFrame(frame);
  const dt = Math.min(now - last, 100) / 1000;
  last = now;
  clock += dt;
  const target = flat();
  const k = 1 - Math.exp(-dt * 2.4);
  current = current.map((v, i) => v + (target[i] - v) * k);
  mouse[0] += (mouseTo[0] - mouse[0]) * k;
  mouse[1] += (mouseTo[1] - mouse[1]) * k;
  draw();
};

const play = () => {
  cancelAnimationFrame(raf);
  if (gl && onScreen && !still) raf = requestAnimationFrame(frame);
};

const onPointer = (e) => {
  if (!onScreen) return;
  mouseTo[0] = e.clientX / window.innerWidth;
  mouseTo[1] = 1 - e.clientY / window.innerHeight;
};

const resize = () => {
  narrow = canvas.value.clientWidth < 768;
  // The image is pure low-frequency colour, so a quarter of the pixels is plenty.
  canvas.value.width = Math.max(64, Math.round(canvas.value.clientWidth / 4));
  canvas.value.height = Math.max(64, Math.round(canvas.value.clientHeight / 4));
  gl.viewport(0, 0, canvas.value.width, canvas.value.height);
  draw();
};

onMounted(() => {
  gl = canvas.value.getContext('webgl', { antialias: false, powerPreference: 'low-power' });
  if (!gl) return;
  const program = gl.createProgram();
  [[gl.VERTEX_SHADER, VERT], [gl.FRAGMENT_SHADER, FRAG]].forEach(([type, src]) => {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, src);
    gl.compileShader(shader);
    gl.attachShader(program, shader);
  });
  gl.linkProgram(program);
  if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
    gl = null;
    return;
  }
  gl.useProgram(program);
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
  gl.enableVertexAttribArray(0);
  gl.vertexAttribPointer(gl.getAttribLocation(program, 'a'), 2, gl.FLOAT, false, 0, 0);
  u = Object.fromEntries(['r', 'm', 't', 'mode', 'c'].map((n) => [n, gl.getUniformLocation(program, n)]));

  resizeObs = new ResizeObserver(resize);
  resizeObs.observe(canvas.value);
  viewObs = new IntersectionObserver(([entry]) => {
    onScreen = entry.isIntersecting;
    play();
  });
  viewObs.observe(root.value);
  window.addEventListener('pointermove', onPointer, { passive: true });
  canvas.value.classList.add('is-live');
});

watch([colors, lang], () => {
  if (gl && still) {
    current = flat();
    draw();
  }
});

onBeforeUnmount(() => {
  cancelAnimationFrame(raf);
  resizeObs?.disconnect();
  viewObs?.disconnect();
  window.removeEventListener('pointermove', onPointer);
  gl?.getExtension('WEBGL_lose_context')?.loseContext();
  gl = null;
});
</script>

<template>
  <div ref="root" class="sky" :style="fallback" aria-hidden="true">
    <canvas ref="canvas" class="sky-canvas" />
    <!-- Every photo stays mounted and decoded, so a change is only an opacity fade. -->
    <div class="sky-photo">
      <img v-for="(src, i) in images" :key="src" :src="src" alt="" :class="{ 'is-active': i === active }" />
    </div>
  </div>
</template>
