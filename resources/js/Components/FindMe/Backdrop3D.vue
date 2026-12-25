<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import * as THREE from 'three';

const host = ref<HTMLDivElement | null>(null);
let cleanup = () => { };

onMounted(() => {
    const el = host.value;
    if (!el) return;

    let renderer: THREE.WebGLRenderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    } catch {
        return;
    }
    renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
    renderer.domElement.className = 'backdrop3d-canvas';
    el.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    scene.fog = new THREE.Fog(0xf7f7f1, 14, 30);

    const camera = new THREE.PerspectiveCamera(55, innerWidth / innerHeight, 0.1, 100);
    camera.position.z = 14;

    scene.add(new THREE.HemisphereLight(0xffffff, 0xd8f5e3, 1.5));
    const sun = new THREE.DirectionalLight(0xffffff, 1.6);
    sun.position.set(5, 8, 6);
    scene.add(sun);
    const pointerLight = new THREE.PointLight(0x25d366, 24, 30);
    pointerLight.position.set(0, 1, 5);
    scene.add(pointerLight);

    const group = new THREE.Group();
    scene.add(group);

    type Blob = {
        mesh: THREE.Mesh;
        base: THREE.Vector3;
        phase: number;
        speed: number;
        original: Float32Array;
    };

    const blobDefs = [
        { color: 0x25d366, position: [-6.2, 3.1, -2], scale: 2.5, opacity: 0.82 },
        { color: 0xffc629, position: [6.6, 2.6, -3], scale: 3.1, opacity: 0.78 },
        { color: 0x075e54, position: [-7.2, -3.2, -1], scale: 2.1, opacity: 0.62 },
        { color: 0xa3e635, position: [7.1, -3.6, -2], scale: 2.6, opacity: 0.7 },
        { color: 0x25d366, position: [0.4, 4.8, -5], scale: 3.6, opacity: 0.38 },
        { color: 0x111827, position: [-1.5, -4.6, -4], scale: 2.9, opacity: 0.42 },
    ];

    const blobs: Blob[] = blobDefs.map((def, i) => {
        const geometry = new THREE.IcosahedronGeometry(1, 4);
        const original = Float32Array.from(geometry.getAttribute('position').array as Float32Array);
        const material = new THREE.MeshPhysicalMaterial({
            color: def.color,
            roughness: 0.28,
            metalness: 0.05,
            clearcoat: 0.7,
            clearcoatRoughness: 0.35,
            transparent: true,
            opacity: def.opacity,
            emissive: def.color,
            emissiveIntensity: 0.06,
        });
        const mesh = new THREE.Mesh(geometry, material);
        mesh.position.set(def.position[0], def.position[1], def.position[2]);
        mesh.scale.setScalar(def.scale);
        group.add(mesh);
        return {
            mesh,
            base: mesh.position.clone(),
            phase: i * 1.7,
            speed: 0.9 + i * 0.16,
            original,
        };
    });

    const particleCount = 180;
    const particlePositions = new Float32Array(particleCount * 3);
    for (let i = 0; i < particleCount; i++) {
        particlePositions[i * 3] = (Math.random() - 0.5) * 20;
        particlePositions[i * 3 + 1] = (Math.random() - 0.5) * 12;
        particlePositions[i * 3 + 2] = -6 + Math.random() * 8;
    }
    const particleGeometry = new THREE.BufferGeometry();
    particleGeometry.setAttribute('position', new THREE.BufferAttribute(particlePositions, 3));
    const particles = new THREE.Points(
        particleGeometry,
        new THREE.PointsMaterial({ color: 0x075e54, size: 0.06, transparent: true, opacity: 0.45, depthWrite: false }),
    );
    group.add(particles);

    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let px = 0;
    let py = 0;
    let tx = 0;
    let ty = 0;
    let frame = 0;

    const morph = (blob: Blob, time: number) => {
        const attribute = blob.mesh.geometry.getAttribute('position') as THREE.BufferAttribute;
        const arr = attribute.array as Float32Array;
        const o = blob.original;
        for (let i = 0; i < arr.length; i += 3) {
            const ox = o[i];
            const oy = o[i + 1];
            const oz = o[i + 2];
            const wobble = Math.sin(time * blob.speed + blob.phase + ox * 2.1 + oy * 1.7 + oz * 2.6) * 0.16
                + Math.sin(time * blob.speed * 0.63 + blob.phase * 1.7 + oy * 3.1) * 0.07;
            const s = 1 + wobble;
            arr[i] = ox * s;
            arr[i + 1] = oy * s;
            arr[i + 2] = oz * s;
        }
        attribute.needsUpdate = true;
        blob.mesh.geometry.computeVertexNormals();
    };

    const tick = (tms: number) => {
        const t = tms * 0.001;
        px += (tx - px) * 0.045;
        py += (ty - py) * 0.045;

        group.rotation.y = px * 0.28;
        group.rotation.x = py * 0.16;
        pointerLight.position.x = px * 6;
        pointerLight.position.y = -py * 4 + 1;

        blobs.forEach((blob, i) => {
            morph(blob, t);
            blob.mesh.position.set(
                blob.base.x + Math.sin(t * 0.5 + blob.phase) * 0.45 + px * (0.4 + i * 0.12),
                blob.base.y + Math.cos(t * 0.42 + blob.phase * 1.3) * 0.4 - py * (0.3 + i * 0.1),
                blob.base.z,
            );
            blob.mesh.rotation.y = t * 0.18 + blob.phase + i;
            blob.mesh.rotation.x = Math.sin(t * 0.3 + blob.phase) * 0.25;
        });

        particles.rotation.y = t * 0.02 + px * 0.08;
        particles.rotation.x = py * 0.05;

        renderer.render(scene, camera);
        frame = requestAnimationFrame(tick);
    };

    const onPointerMove = (e: PointerEvent) => {
        tx = (e.clientX / innerWidth - 0.5) * 2;
        ty = (e.clientY / innerHeight - 0.5) * 2;
    };

    const resize = () => {
        renderer.setSize(innerWidth, innerHeight, false);
        camera.aspect = innerWidth / innerHeight;
        camera.updateProjectionMatrix();
        if (reducedMotion) renderer.render(scene, camera);
    };

    const observer = new ResizeObserver(resize);
    observer.observe(el);
    resize();
    addEventListener('pointermove', onPointerMove, { passive: true });
    addEventListener('resize', resize);

    if (reducedMotion) {
        blobs.forEach((blob) => morph(blob, 1.2));
        renderer.render(scene, camera);
    } else {
        frame = requestAnimationFrame(tick);
    }

    cleanup = () => {
        cancelAnimationFrame(frame);
        observer.disconnect();
        removeEventListener('pointermove', onPointerMove);
        removeEventListener('resize', resize);
        scene.traverse((o) => {
            if (o instanceof THREE.Mesh || o instanceof THREE.Points) {
                o.geometry.dispose();
                const material = o.material as THREE.Material | THREE.Material[];
                if (Array.isArray(material)) material.forEach((m) => m.dispose());
                else material.dispose();
            }
        });
        renderer.dispose();
        renderer.domElement.remove();
    };
});

onBeforeUnmount(() => cleanup());
</script>

<template>
    <div ref="host" class="backdrop3d" aria-hidden="true"></div>
</template>

<style scoped>
.backdrop3d {
    position: fixed;
    inset: 0;
    z-index: 0;
    overflow: hidden;
    pointer-events: none;
    background:
        radial-gradient(1000px 600px at 15% 10%, rgba(37, 211, 102, 0.2), transparent 60%),
        radial-gradient(900px 700px at 85% 20%, rgba(255, 198, 41, 0.22), transparent 60%),
        linear-gradient(180deg, #ffffff 0%, #f7f7f1 100%);
}

.backdrop3d-canvas {
    width: 100%;
    height: 100%;
    display: block;
}
</style>
