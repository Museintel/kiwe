# Animation and interactive artboards

## Make motion part of the design

Decide what the visitor should notice, understand or do. Sketch the first frame, the action and the resting frame. Show a product rotation when a shopper needs to see different sides. Animate a graphic during an editorial sequence when time reveals something the static composition cannot. Keep primary text, purchase and navigation actions available while the animation loads. On a touch screen use explicit gestures or controls for interactions that depend on a mouse.

- Use CSS for focus, hover, short state transitions and simple reveals. Prefer transforms and opacity for motion. Keep state and position understandable with motion reduced.
- Use GSAP for an intentional sequence that coordinates multiple elements. Scope selectors and timelines to their region. Use `gsap.matchMedia()` to select viewport and reduced-motion treatments and revert timelines and scroll triggers on teardown. If geometry changes after assets load, check the trigger positions. Try the return scroll and an orientation change. [GSAP matchMedia](https://gsap.com/docs/v3/GSAP/gsap.matchMedia()/), [ScrollTrigger](https://gsap.com/docs/v3/Plugins/ScrollTrigger/)
- Use Three.js for actual spatial composition such as examining an object. Supply a useful static view and equivalent controls. Load the scene when it is needed, adapt render size and effects to the device, pause offscreen work and dispose of geometries, materials, textures and listeners when the scene ends. Keep key copy, captions and actions in HTML around the canvas. [Three.js cleanup](https://threejs.org/manual/pages/cleanup.html)

## Deliver the actual visual experience

Supply the local asset and script dependencies required by the artboard, with provenance and versions. Test the opened source at phone, tablet and desktop widths, including entry, interaction, exit, resize and reduced motion. Check keyboard and touch controls, script failure, image and model loading, visible content, scrolling and console errors. Use a recording when the intended motion cannot be understood from screenshots.

Start's hosted review supports a bounded authored fragment and its sandboxed preview script. Use the portable HTML/CSS/JS artboard for dependencies or scenes that need a broader runtime. Mark the purpose of each script when handing off the accepted artboard. Scroll or spatial motion required in the final design is part of the visual contract. Demo-only clicks or data simulations belong to the preview. Record the intended fallback and use Start's separate handoff check to verify any production runtime support.
