<template>
  <vx-card title="HS Alerts">
    <div v-if="items.length > 0" class="carousel-container">
      <VueSlickCarousel v-bind="slickSettings" ref="carousel">
        <!-- Render your content dynamically -->
        <div class="carousel-slide" v-for="(content, index) in contents" :key="index">
          <div class="content-wrapper" v-html="content"></div>
        </div>
      </VueSlickCarousel>
    </div>
    <div v-else>
      <VueSlickCarousel :options="carouselSettings">
        <!-- Single slide -->
        <div class="slide-content">
          <h2 class="center-text">Nothing available</h2>
        </div>
      </VueSlickCarousel>
    </div>
  </vx-card>
</template>

<script>
import VueSlickCarousel from "vue-slick-carousel";
import "vue-slick-carousel/dist/vue-slick-carousel.css";

export default {
  components: { VueSlickCarousel },
  data() {
    return {
      items: [],
      contents: [],
      slickSettings: {
        dots: true, // Show navigation dots
        arrows: true, // Show next/prev arrows
        infinite: true, // Enable infinite scrolling
        slidesToShow: 1, // Number of visible slides
        slidesToScroll: 1, // Number of slides to scroll at a time
        autoplay: true, // Enable auto slide
        autoplaySpeed: 2000, // Speed of auto slide in milliseconds (2 seconds)
        pauseOnHover: true, // Pause auto slide when hovered
        // adaptiveHeight: "false",
      },
    };
  },
  methods: {
    fetchSlides() {
      axios
        .get(`/api/admin/getSlider`)
        .then((resp) => {
          this.items = resp.data.data;
          console.log("item", this.items);
          this.contents = this.items.map((item) => item.content);
        })
        .catch((error) => {
          console.error("Error fetching slides:", error);
        });
    },
  },
  mounted() {
    this.$root.$on("update-slide", (obj) => {
      console.log("chala slider root");
      this.fetchSlides();
    });
  },
  created() {
    this.fetchSlides();
  },
};
</script>
<style scoped>
.carousel-container {
  width: 100%;
  max-width: 800px; /* Adjust to your layout */
  margin: auto;
  position: relative;
}

.carousel-slide {
  height: 352px; /* Fixed height for the slide */
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden; /* Ensures content stays within the slide */
}

.carousel-content {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
}

.carousel-content img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain; /* Ensures the image scales proportionally and stays inside */
}
.vx-card .vx-card__collapsible-content .vx-card__body {
  padding: 1;
}
.slide-content {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 300px; /* Adjust the height of the carousel slide */
  background-color: #f0f0f0; /* Background color for better visibility */
}

.center-text {
  text-align: center;
  font-size: 20px;
  font-weight: bold;
  position: absolute; /* Ensure it's properly centered */
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
}
</style>
