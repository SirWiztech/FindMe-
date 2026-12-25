<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref } from 'vue';
import * as THREE from 'three';
const host = ref<HTMLDivElement>();
let cleanup = () => {};
onMounted(() => {
  const el = host.value!;
  let renderer: THREE.WebGLRenderer;
  try { renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true }); } catch { return; }
  renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
  el.appendChild(renderer.domElement);
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 100);
  camera.position.z = 11;
  scene.add(new THREE.AmbientLight(0xffffff, 1.8));
  const sun = new THREE.DirectionalLight(0xffffff, 1.5);
  sun.position.set(3, 5, 6); scene.add(sun);

  // chat-bubble shape from the logo, extruded into 3D
  const s = new THREE.Shape();
  s.moveTo(-1, 0); s.absarc(0, 0, 1, Math.PI, -Math.PI / 2, true);
  s.lineTo(-0.85, -1); s.quadraticCurveTo(-1, -1, -1, -0.85);
  const geo = new THREE.ExtrudeGeometry(s, { depth: 0.35, bevelSize: 0.08, bevelThickness: 0.08, curveSegments: 40 });
  geo.center();
  const items = [
    [0x25d366, 0, 0.2, 0, 1.7], [0xffc629, -2.9, 2, -1, 0.8], [0x000000, 2.9, 1.7, -2, 0.9],
    [0x075e54, -2.5, -2.1, -2, 0.7], [0xffc629, 2.6, -1.9, 0, 0.65],
  ].map(([color, x, y, z, size]) => {
    const m = new THREE.Mesh(geo, new THREE.MeshStandardMaterial({ color, roughness: 0.35 }));
    m.position.set(x, y, z); m.scale.setScalar(size); m.userData.y = y;
    scene.add(m); return m;
  });
  const dot = new THREE.Mesh(new THREE.SphereGeometry(0.2, 32, 32), new THREE.MeshStandardMaterial({ color: 0xffffff }));
  dot.position.set(0.25, 0, 0.35); items[0].add(dot);

  let px = 0, py = 0, frame = 0;
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const move = (e: PointerEvent) => { px = e.clientX / innerWidth - 0.5; py = e.clientY / innerHeight - 0.5; };
  const resize = () => {
    const w = el.clientWidth, h = el.clientHeight;
    renderer.setSize(w, h); camera.aspect = w / h;
    camera.position.z = camera.aspect < 1 ? 11 / camera.aspect : 11;
    camera.updateProjectionMatrix(); renderer.render(scene, camera);
  };
  const tick = (t: number) => {
    items.forEach((m, i) => {
      m.position.y = m.userData.y + Math.sin(t / 900 + i) * 0.18;
      m.rotation.y = Math.sin(t / 1400 + i) * 0.35 + px * 0.6;
      m.rotation.x = py * 0.4;
    });
    renderer.render(scene, camera); frame = requestAnimationFrame(tick);
  };
  const ro = new ResizeObserver(resize); ro.observe(el); resize();
  addEventListener('pointermove', move);
  if (!still) frame = requestAnimationFrame(tick);
  cleanup = () => {
    cancelAnimationFrame(frame); ro.disconnect(); removeEventListener('pointermove', move);
    scene.traverse((o) => { if (o instanceof THREE.Mesh) { o.geometry.dispose(); (o.material as THREE.Material).dispose(); } });
    renderer.dispose(); renderer.domElement.remove();
  };
});
onBeforeUnmount(() => cleanup());
</script>
<template><div ref="host" aria-hidden="true" style="width:100%;height:100%"></div></template>
