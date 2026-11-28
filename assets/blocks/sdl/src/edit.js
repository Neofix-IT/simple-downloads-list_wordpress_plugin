/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from "@wordpress/i18n";

/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, InspectorControls } from "@wordpress/block-editor";

import apiFetch from "@wordpress/api-fetch";
import { addQueryArgs } from "@wordpress/url";

import { useState, useEffect, RawHTML } from "@wordpress/element";

/**
 * Import Selectcontrol for the sidebar block settings
 */
import { SelectControl, PanelBody, Spinner } from "@wordpress/components";

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit({ attributes: { category }, setAttributes }) {
  const [categories, setCategories] = useState(null);
  const [blockContent, setBlockContent] = useState(null);

  useEffect(() => {
    apiFetch({ path: "neofix-sdl/v1/download-categories/" })
      .then(setCategories)
      .catch(() => setCategories([]));
  }, []);

  useEffect(() => {
    apiFetch({
      path: addQueryArgs("neofix-sdl/v1/editor-preview/", {
        category: category ?? "",
      }),
    })
      .then(setBlockContent)
      .catch(() => setBlockContent(""));
  }, [category]);

  let settings;
  if (categories) {
    settings = (
      <SelectControl
        label={__("Categories", "simple-downloads-list")}
        value={category}
        options={[
          { label: __("All categories", "simple-downloads-list"), value: "" },
          ...categories.map((cat) => ({ label: cat, value: cat })),
        ]}
        onChange={(newCategory) => {
          setAttributes({ category: newCategory });
        }}
      />
    );
  } else {
    settings = <Spinner />;
  }

  return (
    <>
      <InspectorControls>
        <PanelBody title={__("Settings", "simple-downloads-list")}>
          {settings}
        </PanelBody>
      </InspectorControls>

      <div {...useBlockProps()}>
        {blockContent === null ? <Spinner /> : <RawHTML>{blockContent}</RawHTML>}
      </div>
    </>
  );
}
