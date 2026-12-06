// Alpine "productImage" component: removes a product photo's background with a
// non-AI colour-key flood fill, previews it over the chosen background, and feeds
// the processed WebP/PNG back into the form's real file input.
export function registerProductImage(Alpine) {
    Alpine.data('productImage', (config = {}) => ({
        backgroundRemoved: Boolean(config.backgroundRemoved),
        existingImage: config.existingImage || null,
        existingOriginal: config.existingOriginal || null,
        defaultType: config.defaultType || 'none',
        defaultColor: config.defaultColor || null,
        defaultImage: config.defaultImage || null,
        messages: config.messages || {},

        autoRemove: true,
        tolerance: 40,
        feather: true,
        picking: false,
        busy: false,
        removed: false,
        error: '',
        warning: '',
        pickedHex: '',

        originalFile: null,
        originalPreviewUrl: '',
        previewUrl: '',
        pickedColor: null,

        bgType: config.bgType || 'default',
        bgColor: config.bgColor || '#f1f5f9',
        bgImagePreview: config.bgImage || null,

        init() {
            this.removed = this.backgroundRemoved;
            this.previewUrl = this.existingImage || '';
            this.originalPreviewUrl = this.existingOriginal || this.existingImage || '';
        },

        get backgroundStyle() {
            let type = this.bgType;
            let color = this.bgColor;
            let image = this.bgImagePreview;

            if (type === 'default') {
                type = this.defaultType;
                color = this.defaultColor;
                image = this.defaultImage;
            }

            if (type === 'color' && color) {
                return 'background-color: ' + color + ';';
            }

            if (type === 'image' && image) {
                return "background-image: url('" + image + "'); background-size: cover; background-position: center;";
            }

            return 'background-color: #f1f5f9;';
        },

        onFileSelected(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            this.originalFile = file;
            this.originalPreviewUrl = URL.createObjectURL(file);
            this.previewUrl = this.originalPreviewUrl;
            this.removed = false;
            this.pickedColor = null;
            this.pickedHex = '';
            this.error = '';
            this.warning = '';

            this.setOriginalInput(file);
            this.setImageInput(file);

            if (this.autoRemove) {
                this.$nextTick(() => this.process());
            }
        },

        onBackgroundSelected(event) {
            const file = event.target.files && event.target.files[0];
            if (file) {
                this.bgImagePreview = URL.createObjectURL(file);
            }
        },

        queueProcess() {
            clearTimeout(this.processingTimer);
            this.processingTimer = setTimeout(() => this.process(), 180);
        },

        async process() {
            if (!this.originalPreviewUrl || this.busy) return;

            this.busy = true;
            this.error = '';

            try {
                const canvas = await this.buildCanvas(this.originalPreviewUrl);
                this.applyRemoval(canvas);

                const blob = await this.toBlob(canvas);
                if (!blob) {
                    throw new Error('encode');
                }

                if (blob.size > 4 * 1024 * 1024) {
                    this.warning = this.messages.tooLarge || 'The processed image is too large. Try a smaller photo.';
                    this.busy = false;
                    return;
                }

                const type = blob.type === 'image/png' ? 'image/png' : 'image/webp';
                const extension = type === 'image/png' ? 'png' : 'webp';
                const base = (this.originalFile && this.originalFile.name ? this.originalFile.name : 'product')
                    .replace(/\.[^.]+$/, '');

                this.previewUrl = URL.createObjectURL(blob);
                this.removed = true;

                this.setImageInput(new File([blob], base + '.' + extension, { type }));
            } catch (e) {
                this.error = this.messages.encode || 'Could not process this image in the browser.';
            } finally {
                this.busy = false;
            }
        },

        async reEditOriginal() {
            if (!this.existingOriginal) return;

            this.originalPreviewUrl = this.existingOriginal;
            this.originalFile = null;
            this.removed = false;
            this.previewUrl = this.existingOriginal;
            this.autoRemove = true;

            await this.process();
        },

        async restoreOriginal() {
            this.removed = false;
            this.pickedColor = null;
            this.pickedHex = '';
            this.previewUrl = this.originalPreviewUrl;

            try {
                if (this.originalFile) {
                    this.setImageInput(this.originalFile);
                } else if (this.existingOriginal) {
                    const response = await fetch(this.existingOriginal);
                    const blob = await response.blob();
                    const extension = (blob.type.split('/')[1] || 'png').replace('jpeg', 'jpg');
                    this.setImageInput(new File([blob], 'original.' + extension, { type: blob.type }));

                    // Keep the server-side original so saving does not discard it.
                    if (this.$refs.restoreOriginalInput) {
                        this.$refs.restoreOriginalInput.checked = true;
                    }
                }
            } catch (e) {
                // The original stays selected; nothing else to do.
            }

            if (this.$refs.originalInput) {
                this.$refs.originalInput.value = '';
            }
        },

        async pickColorAt(event) {
            if (!this.picking) return;

            const image = event.target;
            const rect = image.getBoundingClientRect();
            if (!rect.width || !rect.height || !image.naturalWidth || !image.naturalHeight) return;

            const scale = Math.min(rect.width / image.naturalWidth, rect.height / image.naturalHeight);
            const renderedWidth = image.naturalWidth * scale;
            const renderedHeight = image.naturalHeight * scale;
            const offsetX = (rect.width - renderedWidth) / 2;
            const offsetY = (rect.height - renderedHeight) / 2;
            const localX = event.clientX - rect.left - offsetX;
            const localY = event.clientY - rect.top - offsetY;

            if (localX < 0 || localY < 0 || localX > renderedWidth || localY > renderedHeight) {
                return;
            }

            try {
                const canvas = await this.buildCanvas(this.originalPreviewUrl);
                const context = canvas.getContext('2d', { willReadFrequently: true });
                const x = Math.min(canvas.width - 1, Math.floor(localX / renderedWidth * canvas.width));
                const y = Math.min(canvas.height - 1, Math.floor(localY / renderedHeight * canvas.height));
                const pixel = context.getImageData(x, y, 1, 1).data;

                this.pickedColor = [pixel[0], pixel[1], pixel[2]];
                this.pickedHex = '#' + [pixel[0], pixel[1], pixel[2]]
                    .map((value) => value.toString(16).padStart(2, '0'))
                    .join('');
                this.picking = false;

                if (this.autoRemove) {
                    await this.process();
                }
            } catch (e) {
                this.error = this.messages.color || 'Could not read that color.';
            }
        },

        setImageInput(file) {
            try {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                this.$refs.imageInput.files = transfer.files;
            } catch (e) {
                this.warning = this.messages.browser
                    || 'Your browser cannot apply the processed image automatically. The original will be uploaded.';
                this.removed = false;
                this.previewUrl = this.originalPreviewUrl;
            }
        },

        setOriginalInput(file) {
            try {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                this.$refs.originalInput.files = transfer.files;
            } catch (e) {
                // Without DataTransfer the original is simply not kept.
            }
        },

        loadImage(url) {
            return new Promise((resolve, reject) => {
                const image = new Image();
                image.onload = () => resolve(image);
                image.onerror = () => reject(new Error('load'));
                image.src = url;
            });
        },

        async buildCanvas(url) {
            const image = await this.loadImage(url);
            const max = 1600;
            const scale = Math.min(1, max / Math.max(image.width, image.height));
            const width = Math.max(1, Math.round(image.width * scale));
            const height = Math.max(1, Math.round(image.height * scale));
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;

            const context = canvas.getContext('2d', { willReadFrequently: true });
            context.drawImage(image, 0, 0, width, height);

            return canvas;
        },

        applyRemoval(canvas) {
            const context = canvas.getContext('2d', { willReadFrequently: true });
            const width = canvas.width;
            const height = canvas.height;
            const image = context.getImageData(0, 0, width, height);
            const data = image.data;
            const background = this.pickedColor || this.sampleBorder(data, width, height);
            const total = width * height;
            const threshold = this.tolerance * this.tolerance;
            const mask = new Uint8Array(total);
            const stack = new Int32Array(total);
            let top = 0;

            const matches = (index) => {
                const offset = index * 4;

                if (data[offset + 3] === 0) {
                    return true;
                }

                const red = data[offset] - background[0];
                const green = data[offset + 1] - background[1];
                const blue = data[offset + 2] - background[2];

                return red * red + green * green + blue * blue <= threshold;
            };

            const push = (index) => {
                if (mask[index] === 0 && matches(index)) {
                    mask[index] = 1;
                    stack[top++] = index;
                }
            };

            for (let x = 0; x < width; x++) {
                push(x);
                push((height - 1) * width + x);
            }

            for (let y = 0; y < height; y++) {
                push(y * width);
                push(y * width + width - 1);
            }

            while (top > 0) {
                const index = stack[--top];
                const x = index % width;
                const y = (index / width) | 0;

                if (x > 0) push(index - 1);
                if (x < width - 1) push(index + 1);
                if (y > 0) push(index - width);
                if (y < height - 1) push(index + width);
            }

            for (let index = 0; index < total; index++) {
                if (mask[index] === 1) {
                    data[index * 4 + 3] = 0;
                }
            }

            if (this.feather) {
                const [backgroundRed, backgroundGreen, backgroundBlue] = background;
                const band = Math.max(1, this.tolerance);
                const clamp = (value) => Math.max(0, Math.min(255, Math.round(value)));

                for (let index = 0; index < total; index++) {
                    if (mask[index] === 1) continue;

                    const x = index % width;
                    const y = (index / width) | 0;
                    const touchesBackground = (x > 0 && mask[index - 1] === 1)
                        || (x < width - 1 && mask[index + 1] === 1)
                        || (y > 0 && mask[index - width] === 1)
                        || (y < height - 1 && mask[index + width] === 1);

                    if (!touchesBackground) continue;

                    const offset = index * 4;
                    const red = data[offset];
                    const green = data[offset + 1];
                    const blue = data[offset + 2];
                    const distanceRed = red - backgroundRed;
                    const distanceGreen = green - backgroundGreen;
                    const distanceBlue = blue - backgroundBlue;
                    const distance = Math.sqrt(
                        (distanceRed * distanceRed)
                        + (distanceGreen * distanceGreen)
                        + (distanceBlue * distanceBlue),
                    );

                    const coverage = Math.max(
                        0,
                        Math.min(1, (distance - this.tolerance) / (band * 0.9)),
                    );

                    if (coverage >= 1) continue;

                    const safe = Math.max(coverage, 0.15);

                    data[offset] = clamp((red - (1 - safe) * backgroundRed) / safe);
                    data[offset + 1] = clamp((green - (1 - safe) * backgroundGreen) / safe);
                    data[offset + 2] = clamp((blue - (1 - safe) * backgroundBlue) / safe);
                    data[offset + 3] = Math.round(data[offset + 3] * coverage);
                }
            }

            context.putImageData(image, 0, 0);
        },

        sampleBorder(data, width, height) {
            const reds = [];
            const greens = [];
            const blues = [];
            const step = Math.max(1, Math.floor(Math.min(width, height) / 60));

            const add = (index) => {
                const offset = index * 4;
                if (data[offset + 3] === 0) return;
                reds.push(data[offset]);
                greens.push(data[offset + 1]);
                blues.push(data[offset + 2]);
            };

            for (let x = 0; x < width; x += step) {
                add(x);
                add((height - 1) * width + x);
            }

            for (let y = 0; y < height; y += step) {
                add(y * width);
                add(y * width + width - 1);
            }

            const median = (values) => {
                values.sort((a, b) => a - b);
                return values.length ? values[Math.floor(values.length / 2)] : 255;
            };

            return [median(reds), median(greens), median(blues)];
        },

        toBlob(canvas) {
            return new Promise((resolve) => {
                if (typeof canvas.toBlob !== 'function') {
                    resolve(null);
                    return;
                }

                canvas.toBlob((blob) => {
                    if (blob && blob.type === 'image/webp') {
                        resolve(blob);
                        return;
                    }

                    canvas.toBlob((fallback) => resolve(fallback), 'image/png');
                }, 'image/webp', 0.92);
            });
        },
    }));
}
