<script setup>
import { onMounted, ref } from 'vue';
import * as THREE from 'three';

const canvasRef = ref(null);
let renderer, scene, camera;

onMounted(() => {
  const canvas = canvasRef.value;
  const width = canvas.clientWidth;
  const height = 400;
  renderer = new THREE.WebGLRenderer({ antialias: true, canvas });
  renderer.setSize(width, height);
  scene = new THREE.Scene();
  scene.background = new THREE.Color(0xf5f5f5);
  camera = new THREE.PerspectiveCamera(45, width/height, 0.1, 1000);
  camera.position.set(0, 2, 6);

  const light = new THREE.DirectionalLight(0xffffff, 1);
  light.position.set(2, 5, 5);
  scene.add(light);
  scene.add(new THREE.AmbientLight(0xffffff, 0.6));

  const gum = new THREE.Mesh(
    new THREE.BoxGeometry(5, 0.3, 2),
    new THREE.MeshPhongMaterial({ color: 0xffebee })
  );
  gum.position.y = -0.5;
  scene.add(gum);

  // Simple tooth placeholders arranged in an arch
  const toothMaterial = new THREE.MeshPhongMaterial({ color: 0xffffff });
  for (let i = -7; i <= 7; i++) {
    const radius = 3.2;
    const angle = (i / 16) * Math.PI;
    const x = Math.sin(angle) * radius;
    const z = Math.cos(angle) * radius * 0.5;
    const tooth = new THREE.Mesh(
      new THREE.CylinderGeometry(0.12, 0.2, 0.5, 16),
      toothMaterial
    );
    tooth.position.set(x, -0.1, z);
    tooth.rotation.x = Math.PI / 2;
    scene.add(tooth);
  }

  const animate = () => {
    renderer.render(scene, camera);
    requestAnimationFrame(animate);
  };
  animate();
});
</script>

<template>
  <canvas ref="canvasRef" class="w-full rounded border border-gray-200"></canvas>
</template>